    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Go to Create Product -->
                <!-- Table list Products -->
                    <h1 class="text-2xl font-bold mb-4">Product List</h1>
                    <table class="min-w-full bg-white" border="1">
                        <thead class="bg-gray-500 text-white rounded">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Size</th>
                                <th class="py-2">Price</th>
                                <th class="py-2">Category</th>
                                <th class="py-2">Availability</th>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>