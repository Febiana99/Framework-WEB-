<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::with('barang')->paginate(10);
        return view('transaksi.index', compact('data'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('transaksi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|integer',
            'jumlah' => 'required|integer|min:1',
        ]);

        $barang = Barang::find($request->barang_id);

        $total = $request->jumlah * $barang->harga_jual;

        // kurangi stok
        $barang->stok -= $request->jumlah;
        $barang->save();

        Transaksi::create([
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'total' => $total,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibuat!');
    }
}
