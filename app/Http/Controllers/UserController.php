<?php

namespace App\Http\Controllers;

use App\Models\Register;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use App\Models\Cart;
class UserController extends Controller
{
    public function viewForm()
    {
        return view('register');
    }
    public function store(Request $request)
    {
        $addUser = new Register();
        $isFirstUser = $addUser->count() === 0 ? 'admin' : 'user';

        $addUser->name = $request->name;
        $addUser->email = $request->email;
        $addUser->password = Hash::make($request->password);
        $addUser->role = $isFirstUser;
        $addUser->save();
        return redirect("/loginForm");
    }
    public function login()
    {
        return view('login');
    }
    public function home()
    {

        $products = Product::all();
        $userID = session()->get('user_id');
        $cart = Cart::where('user_id', $userID)->get();

        return view("user.homePage", [
            'products' => $products,
            'cart' => $cart
        ]);
    }
    public function dashboard()
    {
        // if (session()->has('role') == 'admin') {
        // }else{
        //     return redirect('/loginForm');
        // }
        return view("admin.sections.dashboard_section");
    }
    public function checkAuth(Request $request)
    {
        $checkAuth = Register::where('email', $request->email)->first();

        if ($checkAuth && Hash::Check($request->password, $checkAuth->password)) {
            session([
                'user_id' => $checkAuth->user_id,
                'role' => $checkAuth->role,
                'name' => $checkAuth->name
            ]);
            if ($checkAuth->role === 'admin') {
                return redirect('/dashboard');
            } else {
                return redirect('/');
            }
        }
    }
}
