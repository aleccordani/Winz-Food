<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilToko;


class DashboardController extends Controller
{
    public function index()
    {
        $profilToko = ProfilToko::first(); // Mengambil data profil toko pertama
        return view('dashboard', compact('profilToko'));
    }
}
