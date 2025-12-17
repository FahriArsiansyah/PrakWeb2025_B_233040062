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
    <nav class="bg-white border-b shadow-sm">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center h-16">

        {{-- LEFT --}}
        <a href="{{ route('home') }}" class="text-red-600 font-bold text-lg">
            Rvenz Web
        </a>

        {{-- MIDDLE --}}
        <div class="flex space-x-6">
            <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">
                Home
            </a>
            <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-blue-600">
                Posts
            </a>
            <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-blue-600">
                Categories
            </a>
        </div>

        {{-- RIGHT (LOGIN BUTTON) --}}
        <div class="flex items-center space-x-4">
            @auth
                <a href="{{ route('dashboard.index') }}"
                   class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Dashboard
                </a>
              <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm text-white bg-red-600 rounded-lg hover:bg-red-700">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                    class="px-4 py-2 text-sm text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                    class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </nav>
      
    <main>
        @yield('content')
    </main>

</body>
</html>
