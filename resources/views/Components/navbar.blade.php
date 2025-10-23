<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">
    @php
        $isAuthenticated = session()->has('username');
        $username = session('username', '');
        $isAdmin = $username === 'admin';
        $displayName = $isAuthenticated ? ucfirst($username) : 'Tamu';
    @endphp

    <a class="navbar-brand" href="{{ $isAuthenticated ? route('dashboard') : route('login') }}">
        <i class="fas fa-egg me-1"></i> Bago's Farm
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <div class="navbar-nav ms-auto">
            @if ($isAuthenticated)
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm mx-1">
                    <i class="fas fa-chart-line me-1"></i> Dashboard
                </a>

                <a href="{{ route('pengelolaan') }}" class="btn btn-light btn-sm mx-1">
                    <i class="fas fa-boxes me-1"></i> Pengelolaan
                </a>

                <a href="{{ route('profile') }}" class="btn btn-light btn-sm mx-1">
                    <i class="fas fa-user-circle me-1"></i> Profile {{ $displayName }}
                </a>

                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm mx-1">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm mx-1">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
            @endif
        </div>
    </div>
  </div>
</nav>
