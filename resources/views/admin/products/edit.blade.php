<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редагувати: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{-- ВАЖЛИВО: Метод PUT для оновлення --}}

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Назва</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Категорія</label>
                        <select name="category_id" class="w-full border rounded px-3 py-2">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ціна</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Опис</label>
                        <textarea name="description" class="w-full border rounded px-3 py-2" required>{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Фото (залиште пустим, якщо не хочете змінювати)</label>
                        @if($product->image_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="Current Image" class="h-20 w-auto rounded">
                            </div>
                        @endif
                        <input type="file" name="image" class="w-full">
                    </div>

                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded">Оновити товар</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
