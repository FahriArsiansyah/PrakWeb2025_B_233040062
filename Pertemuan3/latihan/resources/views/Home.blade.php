<x-layout>

<div class="max-w-6xl mx-auto px-6 mt-20">

    {{-- Hero Section --}}
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-3xl p-12 shadow-xl mb-14">
        <h1 class="text-5xl font-extrabold mb-4">Welcome to My Blog</h1>
        <p class="text-xl opacity-90">Explore articles, categories, and insights from our authors.</p>
    </div>

    {{-- Latest Posts --}}
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Latest Posts</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        @foreach ($posts as $post)
        <div class="bg-white rounded-2xl shadow-md border hover:shadow-xl transition p-6">
            <a href="/post/{{ $post->slug }}" 
               class="text-2xl font-semibold text-gray-900 hover:text-blue-600">
               {{ $post->title }}
            </a>

            <p class="mt-2 text-gray-600 line-clamp-2">
                {{ $post->excerpt ?? Str::limit($post->content, 120) }}
            </p>

            <span class="inline-block mt-4 px-3 py-1 text-sm rounded-full bg-purple-600 text-white">
                {{ $post->category->name ?? 'Uncategorized' }}
            </span>
        </div>
        @endforeach

    </div>

</div>

</x-layout>
