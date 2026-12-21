{{-- resources/views/products/create.blade.php --}}
@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Add Product</h1>
            <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">
                Back to Products
            </a>
        </div>

        <form
            id="create-product-form"
            action="{{ route('products.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-4 rounded-lg border border-gray-200 bg-white p-6"
        >
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input id="name" name="name" type="text" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-red-600" data-error="name"></p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                    <input id="category" name="category" type="text" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-red-600" data-error="category"></p>
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Price (USD)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-red-600" data-error="price"></p>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" rows="3" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm"></textarea>
                <p class="mt-1 text-xs text-red-600" data-error="description"></p>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                <input id="image" name="image" type="file" accept="image/*" class="mt-1 w-full text-sm text-gray-600">
                <p class="mt-1 text-xs text-red-600" data-error="image"></p>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300">
                Featured product
            </label>

            <button
                type="submit"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500"
            >
                Save Product
            </button>
        </form>
    </section>

    {{-- HTTP Response Pop-Up --}}
    <div
        id="http-popup"
        class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-lg border p-4 shadow-lg"
        role="alert"
    >
        <div class="flex items-start justify-between gap-3">
            <div>
                <p id="http-popup-status" class="text-xs font-semibold uppercase tracking-wide"></p>
                <p id="http-popup-message" class="mt-1 text-sm"></p>
            </div>
            <button
                type="button"
                id="http-popup-close"
                class="text-xs font-medium opacity-70 hover:opacity-100"
            >
                Close
            </button>
        </div>
    </div>

    <script>
        const form = document.getElementById('create-product-form');
        const popup = document.getElementById('http-popup');
        const popupStatus = document.getElementById('http-popup-status');
        const popupMessage = document.getElementById('http-popup-message');
        const popupClose = document.getElementById('http-popup-close');

        function showPopup(code, message, isSuccess) {
            popupStatus.textContent = `HTTP ${code}`;
            popupMessage.textContent = message;
            popup.className = isSuccess
                ? 'fixed bottom-5 right-5 z-50 max-w-sm rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-lg'
                : 'fixed bottom-5 right-5 z-50 max-w-sm rounded-lg border border-red-200 bg-red-50 p-4 text-red-900 shadow-lg';
            popup.classList.remove('hidden');
        }

        popupClose.addEventListener('click', () => popup.classList.add('hidden'));

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            document.querySelectorAll('[data-error]').forEach((el) => (el.textContent = ''));

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const payload = await response.json().catch(() => ({}));

            if (response.ok) {
                showPopup(response.status, payload.message || 'Product saved.', true);
                form.reset();
                return;
            }

            if (payload.errors) {
                Object.entries(payload.errors).forEach(([field, messages]) => {
                    const target = document.querySelector(`[data-error="${field}"]`);
                    if (target) target.textContent = messages[0];
                });
            }

            showPopup(response.status, payload.message || 'Failed to save product.', false);
        });
    </script>
@endsection