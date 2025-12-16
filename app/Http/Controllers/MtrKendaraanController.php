<?php

namespace App\Http\Controllers;

use App\Models\MtrKendaraan;

class MtrKendaraanController extends Controller
{
    public function index()
    {
        $data = MtrKendaraan::with(['model', 'warna'])->get();
        return view('kendaraan.index', compact('data'));
    }
}
