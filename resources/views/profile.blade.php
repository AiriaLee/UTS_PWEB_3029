@extends('layouts.app')

@section('title', 'Profile - Bago\'s Farm')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Profile User</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-user fa-4x text-info mb-3"></i>
                        <h4>{{ $username }}</h4>
                        <span class="badge bg-success">{{ $role }}</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Username:</strong>
                        </div>
                        <div class="col-md-6">
                            {{ $username }}
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <strong>Role:</strong>
                        </div>
                        <div class="col-md-6">
                            {{ $role }}
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="badge bg-success">Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
