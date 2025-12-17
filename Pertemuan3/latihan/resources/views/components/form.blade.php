@props(['categories'])

<form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid gap-4 grid-cols-2">

        {{-- Title --}}
        <div class="col-span-2">
            <label for="title" class="block mb-2 text-sm font-medium">
                Title
            </label>
            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title') }}"
                class="w-full px-3 py-2 rounded-md border
                    @error('title') border-red-500 @else border-gray-300 @enderror
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter post title"
            >
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category --}}
        <div class="col-span-2">
            <label for="category_id" class="block mb-2 text-sm font-medium">
                Category
            </label>
            <select
                name="category_id"
                id="category_id"
                class="w-full px-3 py-2 rounded-md border
                    @error('category_id') border-red-500 @else border-gray-300 @enderror
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Excerpt --}}
        <div class="col-span-2">
            <label for="excerpt" class="block mb-2 text-sm font-medium">
                Excerpt
            </label>
            <textarea
                name="excerpt"
                id="excerpt"
                rows="3"
                class="w-full px-3 py-2 rounded-md border
                    @error('excerpt') border-red-500 @else border-gray-300 @enderror
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Brief description of the post"
            >{{ old('excerpt') }}</textarea>
            @error('excerpt')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Content --}}
        <div class="col-span-2">
            <label for="body" class="block mb-2 text-sm font-medium">
                Content
            </label>
            <textarea
                name="body"
                id="body"
                rows="6"
                class="w-full px-3 py-2 rounded-md border
                    @error('body') border-red-500 @else border-gray-300 @enderror
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Write your post content here"
            >{{ old('body') }}</textarea>
            @error('body')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Image --}}
        <div class="col-span-2">
            <label for="image" class="block mb-2 text-sm font-medium">
                Image
            </label>
            <input
                type="file"
                name="image"
                id="image"
                class="w-full px-3 py-2 rounded-md border
                    @error('image') border-red-500 @else border-gray-300 @enderror"
            >
            @error('image')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- Footer --}}
    <div class="mt-6 flex gap-3">
        <button
            type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
        >
            Create Post
        </button>

        <a
            href="{{ route('dashboard.index') }}"
            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300"
        >
            Cancel
        </a>
    </div>
</form>
