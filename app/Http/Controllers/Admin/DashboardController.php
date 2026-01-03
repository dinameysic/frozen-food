<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk' => Product::count(),
            'totalSelesai' => Order::where('status', 'selesai')->count(),
            'totalPending' => Order::where('status', 'pending')->count(),
            'totalDiproses' => Order::where('status', 'diproses')->count(),
            'totalDikirim' => Order::where('status', 'dikirim')->count(),
        ]);
    }
}