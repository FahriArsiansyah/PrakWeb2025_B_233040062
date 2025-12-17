<x-dashboard-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">My Posts</h1>

        <a href="{{ route('dashboard.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            + Add Post
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Category</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                <tr class="border-t">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $post->title }}</td>
                    <td class="p-3">{{ $post->category->name ?? 'Uncategorized' }}</td>
                    <td class="p-3 flex space-x-3">
                        <a href="{{ route('dashboard.show', $post) }}"
                           class="text-blue-600">View</a>
                        <a href="{{ route('dashboard.edit', $post) }}"
                           class="text-green-600">Edit</a>

                        <form action="{{ route('dashboard.destroy', $post) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600"
                                    onclick="return confirm('Yakin hapus?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-dashboard-layout>
