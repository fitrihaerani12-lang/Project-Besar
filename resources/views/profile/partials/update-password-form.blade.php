<section>
    <header class="mb-4">
        <h4 class="fw-bold text-dark">
            {{ __('Perbarui Password') }}
        </h4>

        <p class="text-muted small">
            {{ __('Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="current_password" class="form-label">{{ __('Password Saat Ini') }}</label>
            <input type="password" class="form-control" id="current_password" name="current_password"
                autocomplete="current-password">
            @if ($errors->updatePassword->get('current_password'))
                <div class="text-danger small mt-1">
                    @foreach ((array) $errors->updatePassword->get('current_password') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password Baru') }}</label>
            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
            @if ($errors->updatePassword->get('password'))
                <div class="text-danger small mt-1">
                    @foreach ((array) $errors->updatePassword->get('password') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">{{ __('Konfirmasi Password') }}</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                autocomplete="new-password">
            @if ($errors->updatePassword->get('password_confirmation'))
                <div class="text-danger small mt-1">
                    @foreach ((array) $errors->updatePassword->get('password_confirmation') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-muted small mb-0">{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>