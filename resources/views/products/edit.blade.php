<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('products.update', $product->id) }}">
                        @csrf
                        @method('PUT')
                        <label>Name</label>
                        <input type="text" name="name" class="border rounded w-full py-2 px-3 mb-4" value="{{ $product->name }}">
                        <label>Size</label>
                        <input type="text" name="Size" class="border rounded w-full py-2 px-3 mb-4" value="{{ $product->Size }}">
                        <label>Price</label>
                        <input type="number" name="price" class="border rounded w-full py-2 px-3 mb-4" step="0.01" value="{{ $product->price }}">
                        <label>Category</label>
                        <input type="text" name="category" class="border rounded w-full py-2 px-3 mb-4" value="{{ $product->category }}">
                        <label>Availability</label>
                        <select name="available" class="border rounded w-full py-2 px-3 mb-4">
                            <option value="1" {{ $product->available ? 'selected' : '' }}>Available</option>
                            <option value="0" {{ !$product->available ? 'selected' : '' }}>Not Available</option>
                        </select>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update Product
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
