<x-dashboard-layout>
    <x-slot:title>Create New Category</x-slot:title>

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Category Information</h2>

        <form action="{{ route('dashboard.categories.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 text-sm font-medium">
                    Category Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded px-3 py-2
                    @error('name') border-red-500 @enderror"
                >

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Save
                </button>

                <a href="{{ route('dashboard.categories.index') }}"
                   class="px-4 py-2 border rounded hover:bg-gray-100">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-dashboard-layout>
