<x-guest-layout>
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-white">Selamat Datang Kembali</h3>
        <p class="text-gray-400 mt-2">Silakan masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-medium text-sm text-gray-300">Email</label>
            <input id="email"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-600 bg-gray-700 text-white focus:border-yellow-400 focus:ring focus:ring-yellow-400 focus:ring-opacity-50"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-300">Kata Sandi</label>
            <input id="password"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-600 bg-gray-700 text-white focus:border-yellow-400 focus:ring focus:ring-yellow-400 focus:ring-opacity-50"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-600 bg-gray-700 text-yellow-400 shadow-sm focus:ring-yellow-400"
                    name="remember">
                <span class="ms-2 text-sm text-gray-300">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-400 hover:text-yellow-400 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-400"
                    href="{{ route('password.request') }}">
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif
        </div>

        <div class="mt-6">
            <button
                class="w-full inline-flex items-center justify-center px-4 py-3 bg-yellow-400 border border-transparent rounded-md font-bold text-gray-900 uppercase tracking-widest hover:bg-yellow-500 focus:bg-yellow-500 active:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 focus:ring-offset-gray-800 transition ease-in-out duration-150">
                {{ __('Masuk') }}
            </button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-yellow-400 hover:text-yellow-300 transition">
                    Daftar
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>