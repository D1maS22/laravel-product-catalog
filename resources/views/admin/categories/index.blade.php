<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Категорії</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.categories.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">Додати категорію</a>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full">
                    <thead><tr><th class="text-left">Назва</th><th class="text-left">Slug</th><th class="text-right">Дії</th></tr></thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td class="py-2">{{ $category->name }}</td>
                                <td class="py-2">{{ $category->slug }}</td>
                                <td class="py-2 text-right">
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Видалити?');">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
