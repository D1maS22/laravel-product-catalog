<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Управління товарами</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded">Додати товар</a>
            </div>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Назва</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Категорія</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ціна</th>
                            <th class="px-6 py-3 text-right">Дії</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($products as $product)
                            <tr>
                                <td class="px-6 py-4">{{ $product->name }}</td>
                                <td class="px-6 py-4">{{ $product->category->name ?? 'Немає' }}</td>
                                <td class="px-6 py-4">{{ $product->price }} ₴</td>
                                <td class="px-6 py-4 text-right flex justify-end gap-2">
                                    {{-- Кнопка Редагувати --}}
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-yellow-600 hover:text-yellow-900 font-bold">Редагувати</a>
                                    
                                    {{-- Кнопка Видалити --}}
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Видалити?');">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:text-red-900">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
