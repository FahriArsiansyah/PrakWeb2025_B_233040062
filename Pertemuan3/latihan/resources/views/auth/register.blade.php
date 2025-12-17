<x-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white p-8 rounded-lg shadow">

            <h2 class="text-2xl font-bold text-center mb-6">Register</h2>

            @if ($errors->any())
                <div class="mb-4 text-sm text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block mb-1 text-sm font-medium">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="w-full border rounded px-3 py-2"
                        required
                    >
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="w-full border rounded px-3 py-2"
                        required
                    >
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full border rounded px-3 py-2"
                        required
                    >
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium">Confirm Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="w-full border rounded px-3 py-2"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded"
                >
                    Register
                </button>
            </form>

        </div>
    </div>
</x-layout>
