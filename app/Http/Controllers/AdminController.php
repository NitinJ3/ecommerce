<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard(){
       
                $totalproducts = Product::count();
                $totalorders   = Order::count(); 
                $totalusers    = User::count(); 
                $revenue = Order::sum('total_price');

                return view("admin.dashboard", [
                    "totalproducts" => $totalproducts,
                    "totalorders"   => $totalorders,
                    "totalusers"    => $totalusers,
                    "revenue"=>$revenue,
                ]);
            }
    public function users(){
                     return view('admin.users');
    }
    public function usersData(){
            $users = User::select(['id','name','email','mobile']);
            return DataTables::of($users)->make(true);
    }
    public function products(){
                   return view("admin.products");
    }
    public function productsData(Request $request)
    {
       $products = Product::select(['id', 'name', 'description','price']);

    return DataTables::of($products)->make(true);
    }
    public function adminLogout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("welcome")->with('success', 'You have been logged out successfully.');
    }
}
