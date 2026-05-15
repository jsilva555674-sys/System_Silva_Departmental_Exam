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
                    <form method="GET" action="{{ route('reports.index', request()->query()) }}">
                        <!-- Filter By Size -->
                        <label">Filter by Size</label>
                        <select class="w-full rounded mb-3" name="size_filter">
                            <option value="">All Size</option>
                            @foreach ($sizes as $size)
                                <option value="{{ $size->size }}">{{ $size->size }}</option>
                            @endforeach
                        </select>

                        <!-- Filter by Category -->
                         <label">Filter by Category</label>
                        <select class="w-full rounded mb-3" name="category_filter">
                            <option value="">All Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->category }}">{{ $category->category }}</option>
                            @endforeach
                        </select>

                        <!-- Filter by Availability -->
                         <label">Filter by Availability</label>
                         <select class="w-full rounded mb-3" name="available_filter">
                            <option value="">All Category</option>
                            <option value="1">Available</option>
                            <option value="0">Not Available</option>
                        </select>

                        <a class="inline-block bg-gray-500 px-6 py-2 rounded" href="{{ route('reports.index') }}">Clear</a>
                        <button class="bg-blue-500 px-6 py-2 rounded" type="submit">Filter</button>

                        <a class="inline-block bg-red-500 px-6 py-2 rounded" href="{{ route('reports.exportPdf', request()->query()) }}">Export To PDF</a>
                    </form>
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
</x-app-layout>
