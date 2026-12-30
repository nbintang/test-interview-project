<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'productCount' => Product::query()->count(),
            'categoryCount' => Category::query()->count(),
            'stockTotal' => Product::query()->sum('stock'),
            'recentProducts' => Product::query()->with('category')->latest()->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
