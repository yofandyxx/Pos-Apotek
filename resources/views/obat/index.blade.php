@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4">
    <h1 class="h2 fw-bold text-primary"><i class="fas fa-pills me-2"></i>Data Obat</h1>
    <a href="{{ route('obat.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Obat
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Expired</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($obats as $obat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-secondary">{{ $obat->kode_obat }}</span></td>
                        <td>{{ $obat->nama_obat }}</td>
                        <td>{{ $obat->kategori->nama_kategori }}</td>
                        <td>Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $obat->stok_status }}">
                                {{ $obat->stok }} {{ $obat->satuan }}
                            </span>
                        </td>
                        <td>{{ $obat->expired_date->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('obat.edit', $obat->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Yakin ingin menghapus obat?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection