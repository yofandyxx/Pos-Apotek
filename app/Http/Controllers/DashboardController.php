<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalObat = Obat::count();
        $totalKategori = Kategori::count();
        $obatHampirHabis = Obat::where('stok', '<=', DB::raw('stok_minimum'))->count();
        
        $penjualanHariIni = Penjualan::whereDate('tanggal_penjualan', today())->sum('total_harga');
        $penjualanBulanIni = Penjualan::whereMonth('tanggal_penjualan', now()->month)
            ->whereYear('tanggal_penjualan', now()->year)
            ->sum('total_harga');

        $obatTerlaris = DB::table('penjualan_details')
            ->join('obats', 'penjualan_details.obat_id', '=', 'obats.id')
            ->select('obats.nama_obat', DB::raw('SUM(penjualan_details.jumlah) as total_terjual'))
            ->groupBy('obats.id', 'obats.nama_obat')
            ->orderBy('total_terjual', 'DESC')
            ->limit(5)
            ->get();

        $stokMenipis = Obat::where('stok', '<=', DB::raw('stok_minimum'))->get();

        return view('dashboard', compact(
            'totalObat',
            'totalKategori',
            'obatHampirHabis',
            'penjualanHariIni',
            'penjualanBulanIni',
            'obatTerlaris',
            'stokMenipis'
        ));
    }
}