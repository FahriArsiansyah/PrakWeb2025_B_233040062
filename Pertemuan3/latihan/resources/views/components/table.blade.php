<div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">

    {{-- Header: Search & Add --}}
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center gap-4 bg-gradient-to-r from-blue-50 to-indigo-50">
        <form method="GET" action="{{ route('dashboard.index') }}" class="flex-1 max-w-md">
            <label for="search" class="sr-only">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m21 21-5.197-5.197M15 10a5 5 0 1 1-10 0 5 5 0 0 1 10 0Z"/>
                    </svg>
                </div>
                <input
                    type="search"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    class="block w-full ps-9 p-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Search posts..."
                >
            </div>
        </form>

        <a href="{{ route('dashboard.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow transition">
            <svg class="w-5 h-5 me-2" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 4v16m8-8H4"/>
            </svg>
            Add Post
        </a>
    </div>

    {{-- Table --}}
    <table class="w-full text-sm text-left text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3">No</th>
                <th class="px-6 py-3">Image</th>
                <th class="px-6 py-3">Title</th>
                <th class="px-6 py-3">Author</th>
                <th class="px-6 py-3">Category</th>
                <th class="px-6 py-3">Published At</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($posts as $post)
                <tr class="bg-white border-b hover:bg-gray-50">
                    {{-- No --}}
                    <td class="px-6 py-4">
                        {{ $posts->firstItem() + $loop->index }}
                    </td>

                    {{-- Image --}}
                    <td class="px-6 py-4">
                        @if ($post->image)
                            <img
                                src="{{ asset('storage/' . $post->image) }}"
                                alt="{{ $post->title }}"
                                class="w-16 h-16 rounded object-cover"
                            >
                        @else
                            <img
                                src="{{ asset('images/preview.jpg') }}"
                                alt="No Image"
                                class="w-16 h-16 rounded object-cover border"
                            >
                        @endif
                    </td>

                    {{-- Title --}}
                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $post->title }}
                    </td>

                    {{-- Author --}}
                    <td class="px-6 py-4">
                        {{ $post->author->name }}
                    </td>

                    {{-- Category --}}
                    <td class="px-6 py-4">
                        {{ $post->category->name ?? '-' }}
                    </td>

                    {{-- Published --}}
                    <td class="px-6 py-4">
                        {{ $post->created_at->format('d M Y') }}
                    </td>

                    {{-- Action --}}
                    <td class="px-6 py-4 space-x-3">
                        <span class="text-blue-600 hover:underline cursor-pointer">Edit</span>
                        <span class="text-red-600 hover:underline cursor-pointer">Delete</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                        Belum ada data post
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if ($posts->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $posts->links() }}
        </div>
    @endif


    <a href="{{ route('dashboard.edit', $post) }}"
   class="text-blue-600 hover:underline">
   Edit
</a>

</div>
