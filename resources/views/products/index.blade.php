<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Go to Create Product -->
                    <a href="{{ route('products.create') }}" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Create Product
                </a> <br><br><hr><br>
                <!-- Table list Products -->
                    <h1 class="text-2xl font-bold mb-4">Product List</h1>
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-500 text-white rounded">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Size</th>
                                <th class="py-2">Price</th>
                                <th class="py-2">Category</th>
                                <th class="py-2">Availability</th>
                                <th class="py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="py-2">{{ $product->name }}</td>
                                    <td class="py-2">{{ $product->Size }}</td>
                                    <td class="py-2">${{ number_format($product->price, 2) }}</td>
                                    <td class="py-2">{{ $product->category }}</td>
                                    <td class="py-2">
                                        @if ($product->available)
                                            <span class="bg-green-500 text-white py-1 px-2 rounded">Available</span>
                                        @else
                                            <span class="bg-red-500 text-white py-1 px-2 rounded">Not Available</span>
                                        @endif
                                    </td>
                                    <td class="py-2">
                                        <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
