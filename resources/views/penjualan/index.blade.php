@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4">
    <h1 class="h2 fw-bold text-primary"><i class="fas fa-history me-2"></i>Riwayat Transaksi</h1>
    <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Transaksi Baru
    </a>
</div>

<div class="card border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode Transaksi</th>
                        <th>Kasir</th>
                        <th>Total Harga</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualans as $penjualan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-primary">{{ $penjualan->kode_transaksi }}</span></td>
                        <td>{{ $penjualan->user->name }}</td>
                        <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
                        <td>{{ $penjualan->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('penjualan.show', $penjualan->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection