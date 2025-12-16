<?php

namespace App\Http\Controllers;

use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KotaController extends Controller
{
    public function index()
    {
        $kota = Kota::with(['user', 'propinsi'])->paginate(5);
        return view('kota.index', compact('kota'));
    }

    public function create()
    {
        return view('kota.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->can('create', Kota::class)) {
            Kota::create([
                'nama_kota' => $request->nama_kota,
                'user_id'   => auth()->user()->id,
                'propinsi_id' => $request->propinsi_id
            ]);

            return redirect()->route('kota.index')
                ->with('message', 'Data kota berhasil ditambahkan');
        }

        abort(403);
    }

    public function edit($id)
    {
        $kota = Kota::findOrFail($id);
        return view('kota.edit', compact('kota'));
    }

    public function update(Request $request, $id)
    {
        $kota = Kota::findOrFail($id);

        if (auth()->user()->can('update', $kota)) {
            $kota->update($request->all());

            return redirect()->route('kota.index')
                ->with('message', 'Data kota berhasil diubah');
        }

        abort(403);
    }

    public function destroy($id)
    {
        $kota = Kota::findOrFail($id);

        if (auth()->user()->can('delete', $kota)) {
            $kota->delete();

            return redirect()->route('kota.index')
                ->with('message', 'Data kota berhasil dihapus');
        }

        abort(403);
    }

    // ====== GATE TEST ======
    public function gate()
    {
        $kota = Kota::find(1);

        if (Gate::allows('baca-kota', $kota)) {
            echo "ID User : " . auth()->user()->id . "<br>";
            echo "Nama User : " . auth()->user()->name . "<br>";
            echo "Akses membaca kota DIIZINKAN";
        } else {
            echo "ID User : " . auth()->user()->id . "<br>";
            echo "Nama User : " . auth()->user()->name . "<br>";
            echo "Akses membaca kota TIDAK DIIZINKAN";
        }
        exit;
    }
}
