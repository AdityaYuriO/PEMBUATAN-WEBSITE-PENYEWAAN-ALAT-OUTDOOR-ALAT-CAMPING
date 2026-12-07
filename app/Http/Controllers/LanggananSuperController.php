<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuperLangganan;
use Illuminate\Support\Facades\Auth;

class LanggananSuperController extends Controller
{
    public function index() {
        $user = Auth::user();
        $langganan = SuperLangganan::all();
        return view('superAdmin.paket & langganan.paket-langganan', compact('user', 'langganan'));
    }

    public function create() {
        $user = Auth::user();
        return view('superAdmin.paket & langganan.tambah-paket', compact('user'));
    }

    public function store(Request $request)  {
        $request->validate([
            'nama' => 'required',
            'tarif_bulan' => "required",
            'tarif_tahun' => 'required',
            'disbul' => 'required',
            'distah' => 'required',
            'max_unit' => 'required',
            'max_cabang' => 'required',
            'deskripsi' => 'required',
            'populer' => 'required',
            'status' => 'required',
        ]);

        SuperLangganan::create([
            'nama' => $request->nama,
            'tarif_bulan' => $request->tarif_bulan,
            'tarif_tahun' => $request->tarif_tahun,
            'disbul' => $request->disbul,
            'distah' => $request->distah,
            'max_unit' => $request->max_unit,
            'max_cabang' => $request->max_cabang,
            'deskripsi' => $request->deskripsi,
            'populer' => $request->populer,
            'status' => $request->status,
        ]);


        return redirect()->route('langganan.mitra')->with('success', 'Langganan Mitra Berhasil di Tambah');
    }

    public function edit(String $id) {
        $langganan = SuperLangganan::FindOrFAil($id);
        return view('superAdmin.paket & langganan.edit-paket', compact('langganan'));
    }

    public function update(Request $request, String $id) {
        $request->validate([
            'nama' => 'required',
            'tarif_bulan' => "required",
            'tarif_tahun' => 'required',
            'disbul' => 'required',
            'distah' => 'required',
            'max_unit' => 'required',
            'max_cabang' => 'required',
            'deskripsi' => 'required',
            'populer' => 'required',
            'status' => 'required',
        ]);

        $langganan = SuperLangganan::FindOrFail($id);
        $langganan->update([
            'nama' => $request->nama,
            'tarif_bulan' => $request->tarif_bulan,
            'tarif_tahun' => $request->tarif_tahun,
            'disbul' => $request->disbul,
            'distah' => $request->distah,
            'max_unit' => $request->max_unit,
            'max_cabang' => $request->max_cabang,
            'deskripsi' => $request->deskripsi,
            'populer' => $request->populer,
            'status' => $request->status,
        ]);

        return redirect()->route('langganan.mitra')->with('success', 'Paket Berhasil di Ubah');
    }
}
