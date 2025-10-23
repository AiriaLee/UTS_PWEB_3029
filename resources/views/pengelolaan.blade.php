@extends('layouts.app')

@section('title', 'Pengelolaan Stok - Bago\'s Farm')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Pengelolaan Stok</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $isAdmin = session('username') === 'admin';
    @endphp

    @if($isAdmin)
    <!-- Form Tambah Stok Telur -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Stok Telur Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('stok-telur.tambah') }}">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="jenis" placeholder="Jenis Telur" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control" name="stok" placeholder="Stok" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control" name="satuan" placeholder="Satuan" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control" name="harga" placeholder="Harga" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Stok Telur -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-egg me-2"></i>Stok Telur</h5>
            <span class="badge bg-light text-dark">Total: {{ count($stokTelur) }} jenis</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Jenis Telur</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga per Kg</th>
                            @if($isAdmin)
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokTelur as $telur)
                        <tr>
                            @if($isAdmin)
                            <!-- Tampilan untuk Admin (bisa edit) -->
                            <td>
                                <form method="POST" action="{{ route('stok-telur.update', $telur['id']) }}" class="d-inline">
                                    @csrf
                                    <input type="text" class="form-control form-control-sm" name="jenis" value="{{ $telur['jenis'] }}" required>
                            </td>
                            <td>
                                    <input type="number" class="form-control form-control-sm" name="stok" value="{{ $telur['stok'] }}" required>
                            </td>
                            <td>
                                    <input type="text" class="form-control form-control-sm" name="satuan" value="{{ $telur['satuan'] }}" required>
                            </td>
                            <td>
                                    <input type="number" class="form-control form-control-sm" name="harga" value="{{ $telur['harga'] }}" required>
                            </td>
                            <td>
                                    <button type="submit" class="btn btn-warning btn-sm">Update</button>
                                </form>
                                <form method="POST" action="{{ route('stok-telur.hapus', $telur['id']) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                            @else
                            <!-- Tampilan untuk Pembeli (hanya lihat) -->
                            <td>{{ $telur['jenis'] }}</td>
                            <td>{{ $telur['stok'] }}</td>
                            <td>{{ $telur['satuan'] }}</td>
                            <td>Rp {{ number_format($telur['harga'], 0, ',', '.') }}</td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($isAdmin)
    <!-- Form Tambah Stok Pakan -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Stok Pakan Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('stok-pakan.tambah') }}">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="jenis" placeholder="Jenis Pakan" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control" name="stok" placeholder="Stok" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control" name="satuan" placeholder="Satuan" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control" name="harga" placeholder="Harga" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Stok Pakan -->
    <div class="card">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-seedling me-2"></i>Stok Pakan</h5>
            <span class="badge bg-light text-dark">Total: {{ count($stokPakan) }} jenis</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Jenis Pakan</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga per Sak</th>
                            @if($isAdmin)
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokPakan as $pakan)
                        <tr>
                            @if($isAdmin)
                            <!-- Tampilan untuk Admin (bisa edit) -->
                            <td>
                                <form method="POST" action="{{ route('stok-pakan.update', $pakan['id']) }}" class="d-inline">
                                    @csrf
                                    <input type="text" class="form-control form-control-sm" name="jenis" value="{{ $pakan['jenis'] }}" required>
                            </td>
                            <td>
                                    <input type="number" class="form-control form-control-sm" name="stok" value="{{ $pakan['stok'] }}" required>
                            </td>
                            <td>
                                    <input type="text" class="form-control form-control-sm" name="satuan" value="{{ $pakan['satuan'] }}" required>
                            </td>
                            <td>
                                    <input type="number" class="form-control form-control-sm" name="harga" value="{{ $pakan['harga'] }}" required>
                            </td>
                            <td>
                                    <button type="submit" class="btn btn-warning btn-sm">Update</button>
                                </form>
                                <form method="POST" action="{{ route('stok-pakan.hapus', $pakan['id']) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                            @else
                            <!-- Tampilan untuk Pembeli (hanya lihat) -->
                            <td>{{ $pakan['jenis'] }}</td>
                            <td>{{ $pakan['stok'] }}</td>
                            <td>{{ $pakan['satuan'] }}</td>
                            <td>Rp {{ number_format($pakan['harga'], 0, ',', '.') }}</td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
