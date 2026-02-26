<?php

namespace App\Http\Controllers;

use App\Jobs\ImportProductsFromCsv;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
    $products = Product::all(); 
    // $products = Product::paginate(5);

    return view('dashboard', ['products'=>$products]);
    }




    public function show(Product $product){
        $product_image = ProductImage::where('product_id', $product->id)->first();

         return view('product', [
        'product' => $product,
        'product_image'   => $product_image, // $product_image->paths will be an array
    ]);

    }

    public function filter(Request $request){
        $keyword = $request->custom;
        $products = Product::where('name','LIKE',"%{$keyword}%")->get();
        return view('dashboard',['products'=>$products]);
    }

    public function productDelete(Request $request){
        $id = $request->id;
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('admin_dashboard');
    }
    public function addProduct(Request $request){
      $request->validate([
        'csv_file' => 'required|file|mimes:csv,txt|max:10240', // Limit to 10MB
    ]);

    try {
      $path = $request->file('csv_file')->store('imports', 'local');

        
        ImportProductsFromCsv::dispatch($path);

        return redirect()
            ->route('admin.products')
            ->with('success', 'CSV uploaded successfully. The import is running in the background.');

    } catch (Exception $e) {
        // If something goes wrong during upload/dispatch, clean up the file if it exists
        if (isset($path)) {
            Storage::delete($path);
        }

        return redirect()
            ->back()
            ->with('error', 'Upload failed: ' . $e->getMessage());
    }

    }
    
}
