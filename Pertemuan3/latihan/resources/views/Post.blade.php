<x-layout>

<div class="max-w-5xl mx-auto mt-14 px-4">

    <h1 class="text-5xl font-extrabold mb-10 text-gray-900 tracking-tight">
        Latest <span class="text-blue-600">Posts</span>
    </h1>

    @forelse ($posts as $post)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300 p-7 mb-8">

            <a href="/post/{{ $post->slug }}"
               class="text-2xl font-semibold text-gray-900 hover:text-blue-600 transition">
               {{ $post->title }}
            </a>

            <p class="mt-3 text-gray-600 leading-relaxed line-clamp-3">
                {{ $post->excerpt ?? Str::limit($post->content, 120) }}
            </p>

            <div class="mt-5 flex items-center justify-between text-sm">
                <span class="px-3 py-1 rounded-full text-white bg-purple-600">
                    {{ $post->category->name ?? 'Uncategorized' }}
                </span>

                <span class="text-gray-700">
                    By <span class="font-semibold text-blue-600">{{ $post->author->name ?? 'Unknown' }}</span>
                </span>
            </div>

        </div>
    @empty
        <p class="text-gray-600">No posts found.</p>
    @endforelse

</div>

</x-layout>
