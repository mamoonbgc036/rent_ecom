<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function addToCart(Request $request)
    {
        try {
            // Determine session ID or user ID
            $session = auth()->check() ? auth()->id() : Session::getId();

            // Check if the product is already in the cart
            $cartItem = CartItem::where('food_id', $request->id)
                ->where('session_id', $session)
                ->first();

            if ($cartItem) {
                // Increment quantity if qty not provided
                $cartItem->update([
                    'quentity' => $request->qty ?? ($cartItem->quentity + 1)
                ]);

                $message = 'Cart item updated';
            } else {
                // Create new cart item
                $cartItem = CartItem::create([
                    'food_id'    => $request->id,
                    'session_id' => $session,
                    'quentity'   => $request->qty ?? 1
                ]);

                $message = 'Cart item added';
            }

            // Fetch updated cart items with food info
            $cartData = CartItem::with(['food' => function ($q) {
                $q->select('id', 'name', 'base_price');
            }])->where('session_id', $session)->get();

            return redirect()->back()->with([
                'success'      => $message,
                'cartItemData' => $cartData
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function checkout(){
        //item, qty, brand name
        $session = auth()->check() ? auth()->id() : Session::getId();
        $cartItemArray = [];
        $total = 0;
        $cartItems = CartItem::with(['food'=>function($query){
            $query->select('id', 'name','base_price', 'branch_id');
        },
        'food.branch' => function($query){
            $query->select('id', 'name');
        }
        ])->where('session_id', $session)->get();
        if($cartItems){
            foreach($cartItems as $key => $cartItem){
                $cartItemArray['items'][$key] = $cartItem;
                $total += $cartItem->food->base_price;
            }
            $cartItemArray['total'] = $total;
        }
        return Inertia::render('Customer/Checkout', compact('cartItemArray'));
    }

    public function cartItemDelete($cartItemId){
        try {
            CartItem::find($cartItemId)->delete();
               $session = auth()->check() ? auth()->id() : Session::getId();
             $cartData = CartItem::with(['food' => function ($q) {
                $q->select('id', 'name', 'base_price');
            }])->where('session_id', $session)->get();
            return redirect()->back()->with(['success' => 'Item deleted from cart', 'cartItemData' => $cartData]);
        }catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
