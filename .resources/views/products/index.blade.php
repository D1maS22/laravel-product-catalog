<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Каталог товарів') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Фільтри та Пошук -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form action="{{ route('home') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    
                    <!-- Пошук -->
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Пошук товару..." 
                           class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                    <!-- Категорії -->
                    <select name="category" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Всі категорії</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Ціна -->
                    <div class="flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Ціна від" class="w-full border-gray-300 rounded-md shadow-sm">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="до" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <!-- Кнопка -->
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                        Фільтрувати
                    </button>
                </form>
            </div>

            <!-- Список товарів -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                        <!-- Картинка -->
                        <div class="h-48 bg-gray-200 w-full overflow-hidden">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400">Немає фото</div>
                            @endif
                        </div>
                        
                        <!-- Опис -->
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <span class="text-sm text-indigo-500 font-bold">{{ $product->category->name }}</span>
                                <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $product->name }}</h3>
                                <p class="text-gray-600 mt-2 text-sm line-clamp-2">{{ $product->description }}</p>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-xl font-bold text-gray-900">{{ $product->price }} ₴</span>
                                <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                    Детальніше &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-gray-500">
                        Товарів не знайдено :(
                    </div>
                @endforelse
            </div>

            <!-- Пагінація -->
            <div class="mt-6">
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>