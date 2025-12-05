<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function profil()
    {
        return view('pages.profil');
    }

    public function fasilitas()
    {
        return view('pages.fasilitas');
    }

    public function prestasi()
    {
        return view('pages.prestasi');
    }

    public function ppdb()
    {
        return view('pages.ppdb');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }
}
