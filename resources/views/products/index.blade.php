{{-- resources/views/products/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12">
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-xl font-bold tracking-tight text-gray-900 sm:text-2xl">Products</h1>
            <span class="text-sm text-gray-500">
                Page {{ $products->currentPage() }} of {{ max(1, $products->lastPage()) }}
            </span>
            <a
                href="{{ route('products.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500"
            >
                + Add Product
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-2 md:gap-6 lg:grid-cols-4">
            @foreach ($products as $product)
                @php
                    $imageSrc = $product->image
                        ? (str_starts_with($product->image, 'http')
                            ? $product->image
                            : asset('storage/' . ltrim($product->image, '/')))
                        : null;
                @endphp

                <article class="flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white">
                    <a href="{{ route('products.show', $product) }}" class="block aspect-[3/2] w-full bg-gray-100">
                        @if ($imageSrc)
                            <img
                                src="{{ $imageSrc }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover"
                            >
                        @endif
                    </a>

                    <div class="flex flex-1 flex-col gap-1.5 p-3.5 sm:p-4 lg:p-4">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="line-clamp-1 text-sm font-semibold text-gray-900 sm:text-base">
                                <a href="{{ route('products.show', $product) }}" class="hover:underline">
                                    {{ $product->name }}
                                </a>
                            </h2>
                            <span class="shrink-0 text-sm font-medium text-gray-900">
                                ${{ number_format((float) $product->price, 2) }}
                            </span>
                        </div>

                        <p class="line-clamp-2 text-xs text-gray-500 sm:text-sm">
                            {{ $product->description }}
                        </p>

                        <p class="mt-auto pt-2 text-[11px] font-medium uppercase tracking-wide text-indigo-600 sm:text-xs">
                            {{ $product->category }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8 flex items-center justify-between gap-4">
            @if ($products->onFirstPage())
                <span class="cursor-not-allowed rounded-md border border-gray-200 px-4 py-2 text-sm text-gray-400">
                    Previous
                </span>
            @else
                <a
                    href="{{ $products->previousPageUrl() }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Previous
                </a>
            @endif

            @if ($products->hasMorePages())
                <a
                    href="{{ $products->nextPageUrl() }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Next
                </a>
            @else
                <span class="cursor-not-allowed rounded-md border border-gray-200 px-4 py-2 text-sm text-gray-400">
                    Next
                </span>
            @endif
        </div>
    </section>
@endsection