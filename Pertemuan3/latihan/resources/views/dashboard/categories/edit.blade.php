<x-dashboard-layout>
    <x-slot:title>Edit Category</x-slot:title>

    <div class="max-w-md">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Category</h1>

        <form method="POST" action="{{ route('dashboard.categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Category Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard.categories.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Update Category
                </button>
            </div>
        </form>
    </div>

</x-dashboard-layout>