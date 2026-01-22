<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $title = "Dashboard";

        $totalOrder = Order::count();
        $totalProduk = Product::count();

        return view('dashboard', [
            'title' => $title,
            'totalOrder' => $totalOrder,
            'totalProduk' => $totalProduk,
        ]);
    }
}
