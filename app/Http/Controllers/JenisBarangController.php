<?php

namespace App\Http\Controllers;

use App\Models\JenisBarang;
use Illuminate\Http\Request;

class JenisBarangController extends Controller
{
    public function index()
    {
        $data = JenisBarang::paginate(10);
        return view('jenisbarang.index', compact('data'));
    }

    public function create()
    {
        return view('jenisbarang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:100',
        ]);

        JenisBarang::create($request->all());

        return redirect()->route('jenis-barang.index')
            ->with('success', 'Jenis barang berhasil ditambahkan!');
    }

    public function edit(JenisBarang $jenis_barang)
    {
        return view('jenisbarang.edit', compact('jenis_barang'));
    }

    public function update(Request $request, JenisBarang $jenis_barang)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:100',
        ]);

        $jenis_barang->update($request->all());

        return redirect()->route('jenis-barang.index')
            ->with('success', 'Jenis barang berhasil diperbarui!');
    }

    public function destroy(JenisBarang $jenis_barang)
    {
        $jenis_barang->delete();

        return redirect()->route('jenis-barang.index')
            ->with('success', 'Jenis barang berhasil dihapus!');
    }
}
