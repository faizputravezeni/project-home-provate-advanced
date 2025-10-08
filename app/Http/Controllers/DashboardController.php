<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //class DashboardController extends Controller

    public function index()
    {
        $totalProducts = Product::count();
        $totalCategorys = Category::count();
        $totalUsers = User::count();
        

        $productsByCategory = \App\models\Category::withCount('products')->get();
        $categorylabels = $productsByCategory->pluck('name');
        $categorydata = $productsByCategory->pluck('products_count');
        return view('dashboard', compact('categorylabels', 'categorydata','totalProducts','totalCategorys','totalUsers'));
    }
}
