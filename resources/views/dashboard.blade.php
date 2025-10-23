@extends('layouts.app')

@section('title', 'Dashboard - Bago\'s Farm')

@section('content')
<div class="dashboard-container">
    <h2 class="text-center mb-4">Selamat datang, {{ $username }}!</h2>
    <p class="text-center text-muted mb-5">Info terbaru saat ini</p>

    <!-- Info Section -->
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle me-2"></i>
        Anda masuk sebagai <strong>{{ $role }}</strong>.
        @if($role === 'Admin')
        Fitur pengelolaan stok tersedia di tab <strong>Pengelolaan</strong>.
        @else
        Anda dapat melihat informasi stok yang tersedia.
        @endif
    </div>

    <!-- WhatsApp Contact Button -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="fab fa-whatsapp me-2 text-success"></i>Hubungi Penjual</h5>
                    <p class="card-text">Ingin memesan? Hubungi kami via WhatsApp!</p>
                    <a href="https://wa.me/6281234567890?text=Halo%20Bago's%20Farm,%20saya%20ingin%20bertanya%20tentang%20produk%20yang%20tersedia"
                       class="btn btn-success btn-lg" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Chat via WhatsApp
                    </a>
                    <p class="text-muted mt-2 mb-0">
                        <small><i class="fas fa-phone me-1"></i>+62 857-3317-5002</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ array_sum(array_column($stokTelur, 'stok')) }}</h4>
                            <p class="card-text">Total Stok Telur</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-egg fa-2x card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ array_sum(array_column($stokPakan, 'stok')) }}</h4>
                            <p class="card-text">Total Stok Pakan</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-seedling fa-2x card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ count($stokTelur) }}</h4>
                            <p class="card-text">Jenis Telur</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ count($stokPakan) }}</h4>
                            <p class="card-text">Jenis Pakan</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-tags fa-2x card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Section -->
    <h3 class="mb-3">Informasi Stok Detail</h3>

    <!-- Stok Telur Table -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-egg me-2"></i> Stok Telur
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis Telur</th>
                            <th>Stok Tersedia</th>
                            <th>Satuan</th>
                            <th>Harga per Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokTelur as $telur)
                        <tr>
                            <td>{{ $telur['jenis'] }}</td>
                            <td>{{ $telur['stok'] }}</td>
                            <td>{{ $telur['satuan'] }}</td>
                            <td>Rp {{ number_format($telur['harga'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stok Pakan Table -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-seedling me-2"></i> Stok Pakan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis Pakan</th>
                            <th>Stok Tersedia</th>
                            <th>Satuan</th>
                            <th>Harga per Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokPakan as $pakan)
                        <tr>
                            <td>{{ $pakan['jenis'] }}</td>
                            <td>{{ $pakan['stok'] }}</td>
                            <td>{{ $pakan['satuan'] }}</td>
                            <td>Rp {{ number_format($pakan['harga'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
