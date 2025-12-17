<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- NAVBAR -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-red-600">Rvenz Web</h1>
            <div class="space-x-6 text-gray-700 font-medium">
                <a href="/" class="hover:text-red-500">Home</a>
                <a href="/posts" class="hover:text-red-500">Posts</a>
                <a href="/categories" class="hover:text-red-500">Categories</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t mt-10">
        <div class="max-w-7xl mx-auto text-center py-5 text-gray-500">
            © {{ date('Y') }} Laravel App — All Rights Reserved
        </div>
    </footer>

</body>
</html>
