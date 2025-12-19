<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Зображення -->
                    <div class="bg-gray-100 rounded-lg overflow-hidden h-96">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400 text-lg">Зображення відсутнє</div>
                        @endif
                    </div>

                    <!-- Інформація -->
                    <div>
                        <div class="text-sm font-bold text-indigo-600 uppercase tracking-wide">
                            {{ $product->category->name }}
                        </div>
                        <h1 class="mt-2 text-3xl font-extrabold text-gray-900">
                            {{ $product->name }}
                        </h1>
                        <p class="mt-4 text-2xl text-gray-900">
                            {{ $product->price }} ₴
                        </p>
                        
                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900">Опис</h3>
                            <div class="mt-4 prose prose-indigo text-gray-500">
                                {{ $product->description }}
                            </div>
                        </div>

                        <div class="mt-8">
                            <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-md font-medium hover:bg-gray-300">
                                Назад до каталогу
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>