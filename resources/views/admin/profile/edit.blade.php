@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Profil Saya</h3>
            <p class="text-secondary mb-0">Kelola informasi akun dan keamanan Anda.</p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Profile Info & Password --}}
        <div class="col-lg-8">
            {{-- Profile Information --}}
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-dark">Informasi Profil</h6>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password --}}
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-dark">Ganti Password</h6>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        {{-- Right Column: Status & Danger Zone --}}
        <div class="col-lg-4">
            {{-- Account Status --}}
            <div class="card border-0 mb-4 shadow-sm bg-primary bg-opacity-10">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-circle bg-primary text-dark me-3 rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4"
                            style="width: 50px; height: 50px;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">{{ Auth::user()->name }}</h6>
                            <span class="badge bg-primary text-dark px-3 rounded-pill">Administrator</span>
                        </div>
                    </div>
                    <p class="small text-secondary mb-0">
                        Akun Anda memiliki akses penuh ke sistem manajemen. Pastikan untuk menjaga kerahasiaan password
                        Anda.
                    </p>
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
                <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                    <h6 class="fw-bold text-danger mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>Hapus Akun
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="small text-danger mb-3">
                        Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Tindakan ini
                        tidak dapat dibatalkan.
                    </p>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>

    {{-- Custom Styles Override for Partials --}}
    <style>
        /* Override generic partials styles to match Admin Theme if needed */
        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #6c757d;
            /* text-secondary */
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(250, 204, 21, 0.25);
            /* yellow-400 equivalent */
        }
    </style>
@endsection