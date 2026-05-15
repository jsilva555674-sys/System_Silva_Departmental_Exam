<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('products.store') }}">
                        @csrf
                        <label>Name</label>
                        <input type="text" name="name" class="border rounded w-full py-2 px-3 mb-4" required>
                        <label>Size</label>
                        <select name="Size" class="border rounded w-full py-2 px-3 mb-4" required>
                            <option value="">--Select Size--</option>
                            <option value="S">Small</option>
                            <option value="M">Medium</option>
                            <option value="L">Large</option>
                        </select>
                        <label>Price</label>
                        <input type="number" name="price" class="border rounded w-full py-2 px-3 mb-4" step="0.01" required>
                        <label>Category</label>
                        <input type="text" name="category" class="border rounded w-full py-2 px-3 mb-4" required>
                        <label>Availability</label>
                        <select name="available" class="border rounded w-full py-2 px-3 mb-4" required>
                            <option value="1">Available</option>
                            <option value="0">Not Available</option>
                        </select>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create Product
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
