<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;

class WilayahController extends Controller
{
    // Mengambil semua provinsi
    public function provinces()
    {
        return Province::orderBy('name')
            ->get(['id', 'name']);
    }

    // Mengambil kabupaten/kota berdasarkan provinsi
    public function regencies($provinceId)
    {
        return Regency::where('province_id', $provinceId)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    // Mengambil kecamatan berdasarkan kabupaten/kota
    public function districts($regencyId)
    {
        return District::where('regency_id', $regencyId)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    // Mengambil desa/kelurahan berdasarkan kecamatan
    public function villages($districtId)
    {
        return Village::where('district_id', $districtId)
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
