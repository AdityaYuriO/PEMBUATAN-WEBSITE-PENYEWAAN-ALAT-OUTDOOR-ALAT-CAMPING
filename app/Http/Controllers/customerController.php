<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengaturanSistem;

class customerController extends Controller
{
    public function index() {
        $user = Auth::user();
        $tagline = PengaturanSistem::where('key', 'tagline')->value('value');
        $judul = PengaturanSistem::where('key', 'nama_platform')->value('value') ?? 'RimbaRent';
        $logo = PengaturanSistem::where('key', 'logo')->value('value');
        return view('pengunjung.index', compact('logo','judul','user','tagline'));
    }
}
