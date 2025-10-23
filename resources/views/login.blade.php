@extends('layouts.app')

@section('title', 'Login - Bago\'s Farm')

@section('content')
<div class="login-background">
    <div class="login-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 shadow">
                    <div class="text-center mb-4">
                        <i class="fas fa-egg fa-3x text-white mb-3"></i>
                        <h3 class="text-white">Bago's Farm</h3>
                        <p class="text-white-50">Silakan login untuk melanjutkan</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label text-white">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username" name="username"
                                       placeholder="Masukkan username" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label text-white">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>

                    <div class="text-center">
                        <small class="text-white">
                            <strong>Demo Accounts:</strong><br>
                            Username: admin / pembeli<br>
                            Password: password
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
