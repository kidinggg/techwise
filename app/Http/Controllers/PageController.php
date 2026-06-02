<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Halaman Utama (Beranda)
    public function index()
{
    return view('home');
}
    // Halaman Tentang Kami
    public function about()
    {
        return "Ini adalah halaman About: TechWise adalah platform E-Commerce masa depan.";
    }

    // Halaman Kontak
    public function contact()
    {
        return "Hubungi kami di: support@techwise.test";
    }
}