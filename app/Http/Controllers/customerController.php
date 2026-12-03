<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class customerController extends Controller
{
    public function index() {
        $user = Auth::user();
        return view('pengunjung.index', compact('user'));
    }
}
