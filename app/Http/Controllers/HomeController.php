<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $nama_masjid = "Masjid Raya Harapan Mulya";
        $alamat_masjid = "Jl. Efodia 5 No.009, Setiamulya, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17213";
        $durasi_slide = 3000;  // 5 detik
        $running_teks = "Selamat Datang Di Masjid Raya Harapan Mulya";

        return view('front.index', compact('nama_masjid', 'alamat_masjid', 'durasi_slide', 'running_teks'));
    }
}
