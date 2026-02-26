<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ImportProductsFromCsv implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }

    public function handle(): void
    {
        if (!Storage::disk('local')->exists($this->filePath)) {
            throw new Exception("File not found: {$this->filePath}");
        }

        $fullPath = Storage::disk('local')->path($this->filePath);
        $file = fopen($fullPath, 'r');

        if (!$file) {
            throw new Exception("Unable to open file: {$fullPath}");
        }

        // Auto-detect delimiter
        $firstLine = fgets($file);
        $delimiter = str_contains($firstLine, ';') ? ';' : ',';
        rewind($file);

        // Read header
        $header = fgetcsv($file, 1000, $delimiter);
        $header = array_map('strtolower', $header);

        DB::beginTransaction();

        try {

            while (($row = fgetcsv($file, 1000, $delimiter)) !== false) {

                if (count($row) !== count($header)) {
                    continue;
                }

                $data = array_combine($header, $row);

                if (!$data) {
                    continue;
                }

                // Trim values
                $name = trim($data['name'] ?? '');
                $description = trim($data['description'] ?? '');
                $priceRaw = trim($data['price'] ?? '0');

                $price = (int) $priceRaw;

                Product::create([
                    'name'        => $name,
                    'description' => $description,
                    'price'       => $price,
                ]);
            }

            DB::commit();
            fclose($file);

            Storage::disk('local')->delete($this->filePath);
        } catch (Exception $e) {

            DB::rollBack();
            fclose($file);
            throw $e;
        }
    }
}
