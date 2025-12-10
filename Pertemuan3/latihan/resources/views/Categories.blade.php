<x-layout>

<div class="max-w-5xl mx-auto mt-16 px-4">

    <h1 class="text-4xl font-extrabold mb-10 text-gray-900">
        Browse <span class="text-blue-600">Categories</span>
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @foreach ($categories as $category)
        <a href="/categories/{{ $category->slug }}"
           class="block bg-white border rounded-2xl shadow-md hover:shadow-xl transition p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-3">
                {{ $category->name }}
            </h2>

            <p class="text-gray-600 text-sm">
                {{ $category->posts->count() }} posts available
            </p>

        </a>
        @endforeach
    </div>

</div>

</x-layout>
