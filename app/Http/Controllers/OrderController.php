<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SendInvoiceJob;

class OrderController extends Controller
{
     
   public function placeOrder(Request $request)
{
    $cartRows = json_decode($request->input('cartRows'), true); // array
    
    $total = 0;
    $product_ids = [];

    foreach($cartRows as $cart){
        $total += $cart['product']['price']*$cart['quantity'];       // access array keys
        $product_ids[] = $cart['product']['id'];   // store product IDs
    }


    $order = Order::create([
        'user_id' => Auth::id(),
        'product_ids' => $product_ids,
        'total_price' => $total,
        'status' => 'pending'   // optional, but good to set
    ]);

       Cart::where('user_id', Auth::id())->delete();  //empty cart after placing order

       SendInvoiceJob::dispatch($order->id);


    return redirect()->route('cart')->with('success', 'Order placed successfully!');
}

    public function history(){
         $user_orders = Order::where('user_id', Auth::id())->get();
         return view('orders',['user_orders'=>$user_orders]);
    }
    public function remove(Request $request){
        Order::where('id',$request->id)->delete();
        return redirect()->route(('user.order_history'));
    }

 }
