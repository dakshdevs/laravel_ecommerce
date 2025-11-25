<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Chekout;
class CartController extends Controller
{
    public function cart_store(Request $request)
    {
        $userID = session()->get('user_id');
        $isAvailable = Cart::where('user_id', $userID)->where('product_id', $request->id)->first();
        if ($isAvailable && $userID) {
            $isAvailable->quantity += $request->quantity;
            $isAvailable->total += $request->price * $request->quantity;
            $isAvailable->save();
            return redirect()->back();
        } else if (!$isAvailable && $userID) {
            $cart = new Cart();
            $cart->user_id = $userID;
            $cart->product_id = $request->id;
            $cart->name = $request->name;
            $cart->price = $request->price;
            $cart->quantity = $request->quantity;
            $cart->image = $request->image;
            $cart->total = $request->price * $request->quantity;
            $cart->save();
            return redirect()->back();
        } else {
            return redirect('/loginForm');
        }
    }

    public function quantity(Request $request, $id)
    {
        $cart = Cart::find($id);
        if ($request->has('increase')) {
            $cart->quantity += 1;
            $cart->total += $cart->price;
            $cart->save();
            return redirect()->back();
        } else {
            if ($cart->quantity > 1) {
                $cart->quantity -= 1;
                $cart->total -= $cart->price;
                $cart->save();
                return redirect()->back();
            } else {
                $cart->delete();
                return redirect()->back();
            }
        }
    }

    public function checkout()
    {
        $userId = session()->get('user_id');
        $products = Cart::where('user_id', $userId)->get();
        return view('user.checkOut', [
            'products' => $products
        ]);
    }

    public function final(Request $request)
    {
        $userId = session()->get('user_id');
        $cart = Cart::where('user_id', $userId)->get();
        foreach ($cart as $items) {
            $checkout = new Chekout();
            $checkout->user_id = $userId;
            $checkout->first_name = $request->fname;
            $checkout->last_name = $request->lname;
            $checkout->email = $request->email;
            $checkout->address = $request->address;
            $checkout->country = $request->country;
            $checkout->state = $request->state;
            $checkout->zip = $request->zip;
            $checkout->product_name = $items->name;
            $checkout->product_price = $items->price;
            $checkout->product_quantity = $items->quantity;
            $checkout->image = $items->image;
            $items->delete();
            $checkout->save();
        }
        return redirect('/');
    }
}
