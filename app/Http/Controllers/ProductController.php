<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Chekout;
class ProductController extends Controller
{
    public function index()
    {
        return view("admin.sections.add_product");
    }
    public function store(Request $request)
    {
        $product = new Product();
        $product->product_name = $request->product_name;
        $product->product_category = $request->category;
        $product->product_sku = $request->sku;
        $product->product_price = $request->price;
        $product->product_desc = $request->desc;
        if ($request->image != "") {
            $image = $request->image;
            $ext = $image->Extension();
            $uniqueName = time() . $ext;
            $image->move('uploads/product', $uniqueName);
            $product->product_image = $uniqueName;
        }
        $product->save();
        return redirect('/see_product');
    }
    public function see_product()
    {
        $products = Product::all();
        return view('admin.sections.show_product', compact('products'));
    }

    public function edit($id)
    {
        $products = Product::find($id);
        return view('admin.sections.edit', compact('products'));
    }
    public function update($id, Request $request)
    {
        $product = Product::find($id);
        $product->product_name = $request->product_name;
        $product->product_category = $request->category;
        $product->product_sku = $request->sku;
        $product->product_price = $request->price;
        $product->product_desc = $request->desc;
        if ($request->image != "") {
            $image = $request->image;
            $ext = $image->Extension();
            $uniqueName = time() . $ext;
            $image->move('uploads/product', $uniqueName);
            $product->product_image = $uniqueName;
        }
        $product->save();
        return redirect('/see_product');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect('/see_product');
    }

    public function Orders()
    {
        $checkout = Chekout::all();
        return view('admin.sections.orders', [
            'checkout' => $checkout
        ]);
    }

    public function status(Request $request, $id)
    {
        $checkout = Chekout::find($id);
        // echo "<pre>";
        // print_r($checkout->toArray());
        // echo "</pre>";

        if ($request->has('complete')) {
            $checkout->Status = 'complete';
            $checkout->save();
        } else {
            $checkout->Status = 'cancel';
            $checkout->save();
        }
        return redirect()->back();
    }
    public function shop()
    {
        $products = Product::all();

        return view("user.shop", [
            'products' => $products
        ]);
    }
}
