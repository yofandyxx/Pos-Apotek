@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4">
    <h1 class="h2 fw-bold text-primary"><i class="fas fa-receipt me-2"></i>Detail Transaksi</h1>
    <div>
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Transaksi Baru
        </a>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Struk Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-primary">APOTEK SEHAT</h4>
                    <p class="mb-0">Jl. Kesehatan No. 123, Jakarta</p>
                    <p class="mb-0">Telp: (021) 123-4567</p>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Kode Transaksi:</strong><br>
                        <strong>Tanggal:</strong><br>
                        <strong>Kasir:</strong>
                    </div>
                    <div class="col-6 text-end">
                        {{ $penjualan->kode_transaksi }}<br>
                        {{ $penjualan->created_at->format('d/m/Y H:i') }}<br>
                        {{ $penjualan->user->name }}
                    </div>
                </div>
                
                <hr>
                
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan->penjualanDetails as $detail)
                            <tr>
                                <td>{{ $detail->obat->nama_obat }}</td>
                                <td class="text-center">{{ $detail->jumlah }}</td>
                                <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Bayar:</strong></td>
                                <td class="text-end"><strong>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Kembalian:</strong></td>
                                <td class="text-end"><strong>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <hr>
                
                <div class="text-center mt-4">
                    <p class="mb-0">Terima kasih atas kunjungan Anda</p>
                    <p class="mb-0">Semoga lekas sembuh</p>
                </div>
                
                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print me-2"></i>Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, .sidebar, .btn, .d-print-none {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection