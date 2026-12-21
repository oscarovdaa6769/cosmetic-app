<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->orderBy('id')
            ->paginate(8);

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => $responseCode = 201,
                'message' => 'Product saved successfully.',
                'data' => $product,
            ], $responseCode);
        }

        return redirect()
            ->route('products.index')
            ->with('status', 'Product saved successfully.');
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }
}