<!DOCTYPE html>
<html>
<head>
    <title>Your 2FA Code</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <!-- Email body styled to match application styles -->
    <div class="flex items-center justify-center min-h-screen bg-primary-50">
        <div class="w-full max-w-md bg-white rounded-xl shadow-xl p-8 border border-primary-200">
            <div class="flex items-center mb-6">
                <img src="{{ asset('images/smoLogo.webp') }}" alt="Logo" class="h-10 mr-3">
            </div>
            <h2 class="text-xl font-semibold text-primary-800 mb-2">2FA Authentication Code</h2>
            <p class="text-gray-700 mb-5">Use the following code to complete your two-factor authentication:</p>
            <div class="bg-primary-100 p-5 rounded-lg text-center text-2xl font-mono tracking-widest text-primary-800 border border-primary-300 mb-4">
                {{ $code }}
            </div>
            <p class="text-xs text-primary-600 mb-1">This code is valid for 5 minutes.</p>
            <p class="text-xs text-gray-400">If you did not request this code, you can ignore this email.</p>
        </div>
    </div>
</body>
</html>