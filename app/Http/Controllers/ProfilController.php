<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function guru()
    {
        return view('guru');
    }

    public function profil()
    {
        return view('profil');
    }
}