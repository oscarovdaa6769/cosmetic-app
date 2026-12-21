<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->orderBy('id')
            ->take(4)
            ->get(['id', 'name', 'description', 'category', 'price', 'image']);

        return view('home', compact('featuredProducts'));
    }
}