@extends('layout')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">All Posts</h1>
    @forelse($posts as $post)
        <article class="post mb-6 p-4 border rounded">
            <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
            <p class="text-sm text-gray-500">Category: {{ $post->category->name ?? 'Uncategorized' }} — Author: {{ $post->author->name ?? 'Unknown' }}</p>
            <div class="mt-2">{{ $post->content }}</div>
        </article>
    @empty
        <p>No posts found.</p>
    @endforelse
</div>
@endsection
