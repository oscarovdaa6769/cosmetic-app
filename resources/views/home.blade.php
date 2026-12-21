{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Featured Products</h2>
            @if (Route::has('products.index'))
                <a
                    href="{{ route('products.index') }}"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
                >
                    View all &rarr;
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
            @foreach ($featuredProducts as $product)
                @php
                    $image = data_get($product, 'image');
                    $imageSrc = $image
                        ? (str_starts_with($image, 'http') ? $image : asset('storage/' . ltrim($image, '/')))
                        : null;
                @endphp

                <div class="flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white">
                    <div class="aspect-[3/2] w-full bg-gray-100">
                        @if ($imageSrc)
                            <img
                                src="{{ $imageSrc }}"
                                alt="{{ data_get($product, 'name', 'Product') }}"
                                class="h-full w-full object-cover"
                            >
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col gap-1.5 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-semibold text-gray-900">{{ data_get($product, 'name') }}</h3>
                            <span class="font-medium text-gray-900">
                                ${{ number_format((float) data_get($product, 'price', 0), 2) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500">{{ data_get($product, 'description') }}</p>
                        <p class="mt-auto pt-1 text-xs uppercase text-indigo-600">
                            {{ data_get($product, 'category') }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection