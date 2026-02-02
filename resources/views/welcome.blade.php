<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Welcome! 🌤️</h1>
        <p class="text-gray-600 mb-8">Your Laravel Weather App is running successfully on InfinityFree!</p>
        
        <div class="space-y-4">
            <a href="{{ route('weather') }}" class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                Go to Weather Dashboard
            </a>
            
            <div class="pt-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">✅ No build step required</p>
                <p class="text-sm text-gray-500">✅ Works on free hosting</p>
                <p class="text-sm text-gray-500">✅ Powered by Alpine.js & Tailwind</p>
            </div>
        </div>
    </div>
</body>
</html>
