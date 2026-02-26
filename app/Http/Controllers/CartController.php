<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
       public function addToCart(Request $request, Product $product){

                     $request->validate([
                      'quantity' => 'required|integer|min:1'
                     ]);


                     $cart = Cart::create([
                            'user_id'=>Auth::id(),
                            'product_id'=>$product->id,
                            'quantity'=>$request->quantity,
                            'price'=>$product->price,
                     ]);

                     return redirect()->route('product', $product->id)
                 ->with('success', 'Product added to Cart');



       }
              public function getCart() { //important function 
                    
              
                     $cartRows = Cart::where('user_id', Auth::id())->get();
                     $productIds = $cartRows->pluck('product_id');
                     $products = Product::whereIn('id', $productIds)->get()->keyBy('id'); // key by product id

                     // Attach product to cart row
                     foreach ($cartRows as $cart) {
                            $cart->product = $products->get($cart->product_id);
                     }

                     return view('cart', compact('cartRows'));
                     }

       public function destroy($product_id){

                $cartItem = Cart::where('product_id', $product_id)->first();

                     if ($cartItem) {
                            $cartItem->delete(); // Delete the item
                            return redirect()->back()->with('success', 'Item removed from cart.');
                     }

                     return redirect()->back()->with('error', 'Item not found.');
                            } 




 }
