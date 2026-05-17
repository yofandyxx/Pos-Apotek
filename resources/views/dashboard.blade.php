@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4">
    <h1 class="h2 fw-bold text-primary"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-white-50">Total Obat</h5>
                        <h2 class="text-white">{{ $totalObat }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-pills fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-white-50">Total Kategori</h5>
                        <h2 class="text-white">{{ $totalKategori }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tags fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-white-50">Stok Menipis</h5>
                        <h2 class="text-white">{{ $obatHampirHabis }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title text-white-50">Penjualan Hari Ini</h5>
                        <h2 class="text-white">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shopping-cart fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Obat Terlaris -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Obat Terlaris</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th>Total Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($obatTerlaris as $obat)
                            <tr>
                                <td>{{ $obat->nama_obat }}</td>
                                <td><span class="badge bg-success">{{ $obat->total_terjual }} item</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Stok Hampir Habis</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th>Stok Tersedia</th>
                                <th>Stok Minimum</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stokMenipis as $obat)
                            <tr>
                                <td>{{ $obat->nama_obat }}</td>
                                <td><span class="badge bg-danger">{{ $obat->stok }}</span></td>
                                <td>{{ $obat->stok_minimum }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection