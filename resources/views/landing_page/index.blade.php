<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Heyra Trip - Fashion Thrift Asia</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans text-gray-900 bg-white">

    <!-- Navbar -->
    <nav x-data="{ open: false }" class="absolute w-full z-20 top-0 left-0 bg-transparent py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="text-3xl font-bold text-white tracking-tighter">
                        Heyra<span class="text-yellow-400">Trip</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#" class="text-gray-100 hover:text-white hover:underline transition">Beranda</a>
                    <a href="#collections" class="text-gray-100 hover:text-white hover:underline transition">Katalog</a>
                    <a href="#about" class="text-gray-100 hover:text-white hover:underline transition">Tentang Kami</a>

                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4 pl-4 border-l border-gray-500">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                    class="text-white font-semibold hover:text-yellow-300">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-white hover:text-yellow-300">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                        class="px-5 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold rounded-full transition shadow-lg transform hover:scale-105">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>

                <!-- Mobile menu button -->
                <div class="-mr-2 flex md:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-200 hover:text-white hover:bg-gray-700 focus:outline-none transition">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div :class="{'block': open, 'hidden': ! open}"
            class="hidden md:hidden bg-gray-900 bg-opacity-95 backdrop-blur-md absolute w-full border-t border-gray-700">
            <div class="pt-2 pb-3 space-y-1 px-4">
                <a href="#"
                    class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-gray-700">Beranda</a>
                <a href="#collections"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Katalog</a>
                <a href="#about"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Tentang
                    Kami</a>
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-yellow-400 hover:bg-gray-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-gray-900 overflow-hidden min-h-screen flex items-center">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img class="w-full h-full object-cover object-center opacity-60"
                src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=2070&auto=format&fit=crop"
                alt="Asian Fashion">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
            <div class="text-center sm:text-left sm:max-w-2xl">
                <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-6xl sm:leading-tight">
                    <span class="block">Temukan Gaya</span>
                    <span class="block text-yellow-400">Thrift Asia Otentik</span>
                </h1>
                <p class="mt-4 text-xl text-gray-300 sm:mt-8">
                    Pilihan busana vintage dan secondhand terbaik dari Jepang, Korea, dan sekitarnya. Temukan streetwear
                    unik, gaya klasik abadi, dan fashion berkelanjutan di <span class="font-bold text-white">Heyra
                        Trip</span>.
                </p>
                <div class="mt-8 sm:mt-12 flex justify-center sm:justify-start gap-4">
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto flex items-center justify-center px-8 py-3 border border-transparent text-base font-bold rounded-full text-gray-900 bg-yellow-400 hover:bg-yellow-500 md:py-4 md:text-lg md:px-10 transition transform hover:-translate-y-1 shadow-xl">
                        Mulai Belanja
                    </a>
                    <a href="#about"
                        class="w-full sm:w-auto flex items-center justify-center px-8 py-3 border border-white text-base font-bold rounded-full text-white hover:bg-white hover:text-gray-900 md:py-4 md:text-lg md:px-10 transition">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-16 bg-white relative z-10" id="about">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base font-semibold text-yellow-600 tracking-wide uppercase">Kenapa Memilih Kami</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Toko Thrift Asia Premium
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Kami menghadirkan fashion pre-loved terbaik langsung dari jalanan Tokyo dan Seoul.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition duration-300 border border-gray-100">
                    <div
                        class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Kualitas Impor</h3>
                    <p class="text-gray-600">Pakaian yang bersumber langsung dari Jepang dan Korea, menjamin gaya
                        otentik dan bahan berkualitas tinggi.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition duration-300 border border-gray-100">
                    <div
                        class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Harga Terjangkau</h3>
                    <p class="text-gray-600">Dapatkan merek premium dan pakaian vintage unik dengan harga yang jauh
                        lebih hemat dari harga aslinya.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition duration-300 border border-gray-100">
                    <div
                        class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Pilihan Berkelanjutan</h3>
                    <p class="text-gray-600">Berikan pakaian kesempatan kedua. Thrifting adalah cara ramah lingkungan
                        untuk berbelanja dan mengurangi limbah tekstil.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Collections Preview -->
    <div class="py-16 bg-gray-50" id="collections">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Koleksi Unggulan</h2>
                    <p class="mt-2 text-gray-500">Jelajahi kedatangan terbaru kami.</p>
                </div>
                <a href="#"
                    class="hidden sm:block text-yellow-600 hover:text-yellow-700 font-medium hover:underline">Lihat
                    semua item &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Item 1 -->
                <div
                    class="group relative bg-white rounded-xl shadow-sm hover:shadow-xl transition duration-300 overflow-hidden">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?q=80&w=1887&auto=format&fit=crop"
                            alt="Fashion Pria"
                            class="w-full h-80 object-cover object-center group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm text-gray-700">
                            <a href="#">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                Jaket Vintage
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Gaya Korea</p>
                        <p class="mt-2 text-lg font-bold text-gray-900">Rp 150.000</p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div
                    class="group relative bg-white rounded-xl shadow-sm hover:shadow-xl transition duration-300 overflow-hidden">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1545291730-faff8ca1d4b0?q=80&w=1887&auto=format&fit=crop"
                            alt="Fashion Wanita"
                            class="w-full h-80 object-cover object-center group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm text-gray-700">
                            <a href="#">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                Sweater Oversized
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Brand Jepang</p>
                        <p class="mt-2 text-lg font-bold text-gray-900">Rp 120.000</p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div
                    class="group relative bg-white rounded-xl shadow-sm hover:shadow-xl transition duration-300 overflow-hidden">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1578932750294-f5075e85f44a?q=80&w=1935&auto=format&fit=crop"
                            alt="Streetwear"
                            class="w-full h-80 object-cover object-center group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm text-gray-700">
                            <a href="#">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                Kemeja Flannel
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Uniqlo Vintage</p>
                        <p class="mt-2 text-lg font-bold text-gray-900">Rp 95.000</p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div
                    class="group relative bg-white rounded-xl shadow-sm hover:shadow-xl transition duration-300 overflow-hidden">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1550928431-ee0ec6db30d3?q=80&w=2070&auto=format&fit=crop"
                            alt="Aksesoris"
                            class="w-full h-80 object-cover object-center group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm text-gray-700">
                            <a href="#">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                Celana Denim
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Levis 501</p>
                        <p class="mt-2 text-lg font-bold text-gray-900">Rp 180.000</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center sm:hidden">
                <a href="#" class="text-yellow-600 font-medium hover:text-yellow-500">Lihat semua item &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Newsletter Section (Optional) -->
    <div class="bg-gray-900 py-16">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative py-10 px-6 bg-yellow-400 rounded-3xl overflow-hidden shadow-2xl sm:px-12 sm:py-20">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between">
                    <div class="text-center md:text-left mb-8 md:mb-0 md:w-1/2">
                        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                            Jangan lewatkan update terbaru!
                        </h2>
                        <p class="mt-3 text-lg text-gray-800">
                            Daftar newsletter kami untuk mendapatkan info tentang barang baru dan diskon eksklusif.
                        </p>
                    </div>
                    <div class="w-full md:w-auto">
                        <form class="flex flex-col sm:flex-row gap-2">
                            <input type="email" placeholder="Masukkan email Anda"
                                class="px-5 py-3 rounded-full border-2 border-gray-900 focus:ring-2 focus:ring-gray-900 focus:border-transparent text-gray-900 w-full sm:w-80">
                            <button type="submit"
                                class="px-8 py-3 bg-gray-900 text-white font-bold rounded-full hover:bg-gray-800 transition shadow-lg shrink-0">
                                Berlangganan
                            </button>
                        </form>
                    </div>
                </div>
                <!-- Decorative Circle -->
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-20 rounded-full blur-2xl">
                </div>
                <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-white opacity-20 rounded-full blur-2xl">
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-100 border-t border-gray-200">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
            <div class="flex justify-center space-x-6 md:order-2">
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465 1.067-.047 1.409-.06 3.809-.06s2.742.013 3.768.06zM12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a3.999 3.999 0 110-7.998 3.999 3.999 0 010 7.998zm6.406-11.845a1.44 1.44 0 100-2.881 1.44 1.44 0 000 2.881z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <span class="sr-only">Twitter</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                    </svg>
                </a>
            </div>
            <div class="mt-8 md:mt-0 md:order-1">
                <p class="text-center text-base text-gray-400">
                    &copy; 2025 Heyra Trip. Hak cipta dilindungi undang-undang.
                </p>
            </div>
        </div>
    </footer>

</body>

</html>