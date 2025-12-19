<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full rounded-lg">
                    @else
                        <div class="bg-gray-100 h-64 flex items-center justify-center text-gray-400">Немає фото</div>
                    @endif
                </div>
                <div>
                    <div class="text-indigo-600 font-bold uppercase mb-2">{{ $product->category?->name ?? 'Без категорії' }}</div>
                    
                    <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                    <div class="text-2xl font-bold mb-6">{{ $product->price }} ₴</div>
                    <div class="prose max-w-none text-gray-600 mb-8">
                        {{ $product->description }}
                    </div>
                    <a href="{{ route('home') }}" class="bg-gray-200 px-6 py-3 rounded text-gray-700 hover:bg-gray-300">Назад</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
