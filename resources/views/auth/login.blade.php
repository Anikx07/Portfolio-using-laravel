<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-900 flex items-center justify-center">

    <div class="w-full max-w-sm bg-gray-800 rounded-xl shadow-xl p-8">

        <h1 class="text-2xl font-bold text-white text-center mb-8">Admin Login</h1>

        @if ($errors->any())
            <div class="mb-5 bg-red-500/20 border border-red-500 text-red-300 text-sm rounded-lg px-4 py-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-gray-300 text-sm mb-2">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-indigo-500"
                >
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-sm mb-2">Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2.5 focus:outline-none focus:border-indigo-500"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg transition"
            >
                Sign In
            </button>
        </form>

        <p class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-300 text-sm transition">
                ← Back to portfolio
            </a>
        </p>

    </div>

</body>
</html>
