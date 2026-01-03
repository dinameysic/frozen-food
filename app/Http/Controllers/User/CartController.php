<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // tampilkan keranjang
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->get();
        return view('user.cart.index', compact('cart'));
    }

    // tambah ke keranjang
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $cart->qty += 1;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'qty' => 1
            ]);
        }

        return redirect('/cart')->with('success', 'Produk ditambahkan');
    }

    // update qty
    public function update(Request $request, $id)
    {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cart->qty = $request->qty;
        $cart->save();

        return back();
    }

    // hapus item
    public function delete($id)
    {
        Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back();
    }
}