<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found</title>
		<link rel="stylesheet" href="{{ asset('build/assets/app-Bfh_RNDe.css') }}">

</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">

    <div class="bg-white/90 backdrop-blur-lg shadow-2xl rounded-3xl p-12 text-center max-w-lg w-full">

        <!-- 404 Number -->
        <h1 class="text-8xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-pink-600 drop-shadow-md">
            404
        </h1>

        <!-- Title -->
        <h2 class="text-2xl font-semibold mt-6 text-gray-800">
            Oops! Page Not Found
        </h2>

        <!-- Description -->
        <p class="text-gray-500 mt-3">
            The page you're looking for doesn't exist or has been moved.
        </p>

        <!-- Buttons -->
        <div class="mt-8 flex justify-center gap-4">
          
             <a href="{{ route('home') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-100 transition">
                Go Home
            </a>
        </div>

    </div>

</body>
</html>