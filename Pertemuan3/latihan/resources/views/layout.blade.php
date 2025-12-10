<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Blog')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md py-4 px-6 mb-10">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">Rvenz Web</a>

            <div class="flex gap-6">
                <a href="/" class="hover:text-blue-600">Home</a>
                <a href="/post" class="hover:text-blue-600">Posts</a>
                <a href="/categories" class="hover:text-blue-600">Categories</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>
