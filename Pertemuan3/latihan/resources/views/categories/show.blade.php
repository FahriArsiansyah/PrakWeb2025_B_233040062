<x-layout>

<div class="max-w-5xl mx-auto mt-16 px-4">

    <h1 class="text-4xl font-extrabold mb-10 text-gray-900">
        Posts in <span class="text-blue-600">{{ $category->name }}</span>
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($posts as $post)
        <article class="bg-white border rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden">
            @if ($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
            @endif
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    <a href="/posts/{{ $post->slug }}" class="hover:text-blue-600">{{ $post->title }}</a>
                </h2>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($post->excerpt, 100) }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">{{ $post->created_at->format('M j, Y') }}</span>
                    <a href="/posts/{{ $post->slug }}" class="text-blue-600 text-sm font-medium">Read more</a>
                </div>
            </div>
        </article>
        @empty
        <p class="text-gray-600">No posts in this category yet.</p>
        @endforelse
    </div>

    <div class="mt-12 text-center">
        <a href="{{ route('categories.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
            Back to Categories
        </a>
    </div>

</div>

</x-layout>