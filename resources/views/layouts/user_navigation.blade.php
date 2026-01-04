<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="z-index: 9999;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-1" href="{{ route('dashboard') }}">
            Heyra<span class="text-warning">Shop</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('user.products.show') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}#catalog">
                        Katalog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('user.orders.*') ? 'active' : '' }}"
                        href="{{ route('user.orders.index') }}">
                        Pesanan
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                {{-- Cart Icon --}}
                <a class="btn btn-dark position-relative p-2 border-0 bg-transparent"
                    href="{{ route('user.cart.index') }}">
                    <i class="fas fa-shopping-bag fs-5 text-secondary text-hover-white"
                        style="transition: color 0.2s"></i>
                    @php
                        $cartCount = Auth::check() ? \App\Models\Cart::where('user_id', Auth::id())->sum('quantity') : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-dark">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- User Dropdown --}}
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white" href="#"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm"
                            style="width: 38px; height: 38px; font-size: 0.9rem;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span
                            class="d-none d-md-inline fw-medium small text-uppercase letter-spacing-1">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-2 w-48 rounded-3">
                        <li>
                            <a class="dropdown-item rounded py-2 mb-1 fw-medium small"
                                href="{{ route('profile.edit') }}">
                                <i class="fas fa-user me-2 text-secondary"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded py-2 mb-1 fw-medium small"
                                href="{{ route('user.orders.index') }}">
                                <i class="fas fa-shopping-bag me-2 text-secondary"></i> Pesanan Saya
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider my-2">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item rounded py-2 text-danger fw-bold small">
                                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    .text-hover-white:hover {
        color: white !important;
    }

    .dropdown-item:hover {
        background-color: #F3F4F6;
        color: #111827;
    }

    .dropdown-menu {
        animation: fadeIn 0.2s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>