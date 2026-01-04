<x-guest-layout>
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-white">Buat Akun</h3>
        <p class="text-gray-400 mt-2">Bergabung dengan Heyra Trip hari ini</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-medium text-sm text-gray-300">Nama Lengkap</label>
            <input id="name"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-600 bg-gray-700 text-white focus:border-yellow-400 focus:ring focus:ring-yellow-400 focus:ring-opacity-50"
                type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-gray-300">Email</label>
            <input id="email"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-600 bg-gray-700 text-white focus:border-yellow-400 focus:ring focus:ring-yellow-400 focus:ring-opacity-50"
                type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-300">Kata Sandi</label>
            <input id="password"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-600 bg-gray-700 text-white focus:border-yellow-400 focus:ring focus:ring-yellow-400 focus:ring-opacity-50"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-300">Konfirmasi Kata
                Sandi</label>
            <input id="password_confirmation"
                class="block mt-1 w-full rounded-md shadow-sm border-gray-600 bg-gray-700 text-white focus:border-yellow-400 focus:ring focus:ring-yellow-400 focus:ring-opacity-50"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button
                class="w-full inline-flex items-center justify-center px-4 py-3 bg-yellow-400 border border-transparent rounded-md font-bold text-gray-900 uppercase tracking-widest hover:bg-yellow-500 focus:bg-yellow-500 active:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 focus:ring-offset-gray-800 transition ease-in-out duration-150">
                {{ __('Daftar') }}
            </button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-yellow-400 hover:text-yellow-300 transition">
                    Masuk
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>