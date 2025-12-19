<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Каталог товарів') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form action="{{ route('home') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Пошук..." class="border-gray-300 rounded-md shadow-sm">
                    <select name="category" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">Всі категорії</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Від" class="w-full border-gray-300 rounded-md shadow-sm">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="До" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Фільтрувати</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col p-4">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-48 object-cover w-full mb-4 rounded">
                        @endif
                        <h3 class="text-lg font-bold">{{ $product->name }}</h3>
                        
                        {{-- БЕЗПЕЧНИЙ ВИВІД КАТЕГОРІЇ --}}
                        <p class="text-gray-600 text-sm mb-2">{{ $product->category?->name ?? 'Без категорії' }}</p>
                        
                        <div class="mt-auto flex justify-between items-center">
                            <span class="font-bold text-xl">{{ $product->price }} ₴</span>
                            <a href="{{ route('products.show', $product) }}" class="text-indigo-600">Детальніше &rarr;</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 py-12">Товарів поки немає.</div>
                @endforelse
            </div>
            
            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
