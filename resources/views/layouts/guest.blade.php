<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Heyra Trip') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-900">
    <div class="h-screen flex overflow-hidden">
        <!-- Left Side - Image & Branding -->
        <div class="hidden lg:flex lg:w-2/3 relative bg-gray-900">
            <img src="https://images.unsplash.com/photo-1578932750294-f5075e85f44a?q=80&w=1935&auto=format&fit=crop"
                class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Fashion Background">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/40 to-transparent"></div>

            <div class="relative z-10 p-12 flex flex-col justify-between w-full">
                <div>
                    <a href="/" class="text-4xl font-bold text-white tracking-tighter inline-block">
                        Heyra<span class="text-yellow-400">Trip</span>
                    </a>
                </div>
                <div class="mb-12">
                    <h2 class="text-4xl font-extrabold text-white leading-tight mb-4">
                        Discover Authentic <br>
                        <span class="text-yellow-400">Asian Thrift Style</span>
                    </h2>
                    <p class="text-gray-300 text-lg max-w-md">
                        Join our community of vintage enthusiasts. Find unique drops from Tokyo and Seoul every week.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/3 flex flex-col justify-center items-center p-8 bg-gray-900 overflow-y-auto">
            <div class="w-full max-w-md space-y-8">
                <!-- Mobile Logo (Visible only on small screens) -->
                <div class="lg:hidden text-center mb-8">
                    <a href="/" class="text-4xl font-bold text-white tracking-tighter">
                        Heyra<span class="text-yellow-400">Trip</span>
                    </a>
                </div>

                <!-- Slot Content -->
                <div class="bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8 sm:p-10">
                    {{ $slot }}
                </div>

                <p class="text-center text-gray-500 text-sm">
                    &copy; {{ date('Y') }} Heyra Shop. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>

</html>