<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('user')->latest()->get();
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $obats = Obat::where('stok', '>', 0)->get();
        return view('penjualan.create', compact('obats'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.obat_id' => 'required|exists:obats,id',
                'items.*.jumlah' => 'required|integer|min:1',
                'bayar' => 'required|numeric|min:0'
            ]);

            $totalHarga = 0;
            $items = [];

            foreach ($request->items as $item) {
                $obat = Obat::find($item['obat_id']);
                
                if ($obat->stok < $item['jumlah']) {
                    return back()->withErrors([
                        'stok' => "Stok {$obat->nama_obat} tidak mencukupi. Stok tersedia: {$obat->stok}"
                    ]);
                }

                $subtotal = $obat->harga_jual * $item['jumlah'];
                $totalHarga += $subtotal;

                $items[] = [
                    'obat_id' => $item['obat_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $obat->harga_jual,
                    'subtotal' => $subtotal
                ];
            }

            if ($request->bayar < $totalHarga) {
                return back()->withErrors([
                    'bayar' => 'Jumlah bayar kurang dari total harga'
                ]);
            }

            $kembalian = $request->bayar - $totalHarga;

            $penjualan = Penjualan::create([
                'kode_transaksi' => 'TRX-' . time(),
                'user_id' => auth()->id(),
                'total_harga' => $totalHarga,
                'bayar' => $request->bayar,
                'kembalian' => $kembalian,
                'tanggal_penjualan' => now()
            ]);

            foreach ($items as $item) {
                $penjualan->penjualanDetails()->create($item);
                
                // Update stok obat
                $obat = Obat::find($item['obat_id']);
                $obat->decrement('stok', $item['jumlah']);
            }

            DB::commit();

            return redirect()->route('penjualan.show', $penjualan->id)
                ->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('penjualanDetails.obat', 'user');
        return view('penjualan.show', compact('penjualan'));
    }
}