<x-dashboard-layout>
    <x-slot:title>
        Create New Post
    </x-slot:title>

    <div class="max-w-3xl mx-auto mt-10">
        <h1 class="text-3xl font-bold mb-6 text-center">
            Create New Post
        </h1>

        <div class="bg-white rounded-xl shadow p-8">
            <h2 class="text-lg font-semibold mb-4">
                Post Information
            </h2>

            {{-- FORM POST --}}
            @include('dashboard.partials.post-form')
        </div>
    </div>
</x-dashboard-layout>
