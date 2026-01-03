<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->get();

        $total = 0;
        foreach ($cart as $item) {
            $total += $item->qty * $item->product->harga;
        }

        return view('user.checkout.index', compact('total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string'
        ]);

        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)->get();

        if ($cartItems->count() == 0) {
            return redirect('/cart')->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->qty * $item->product->harga;
        }

        $order = Order::create([
            'user_id' => $userId,
            'alamat' => $request->alamat,
            'total_harga' => $total,
            'status' => 'pending'
        ]);

        // 🔥 kosongkan keranjang
        Cart::where('user_id', $userId)->delete();

        // 🔥 INI YANG KAMU KURANG
        return redirect('/orders')->with('success', 'Pesanan berhasil dibuat');
    }
}