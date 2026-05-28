<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        // Data portofolio statis (bisa kamu edit teksnya di sini)
        $pengalaman = [
            [
                'tahun' => '2025',
                'judul' => 'Juara 1 Web Design Competition',
                'deskripsi' => 'Berhasil meraih tempat pertama dalam kompetisi desain web tingkat nasional dengan menciptakan UI/UX yang inovatif dan responsif.',
                'foto' => 'images/foto-juara.jpg'
            ],
            [
                'tahun' => '2024 - Sekarang',
                'judul' => 'Fullstack Developer Freelance',
                'deskripsi' => 'Membangun berbagai aplikasi web berbasis Laravel dan Tailwind CSS untuk klien lokal maupun internasional.',
                'foto' => null
            ]
        ];

        return view('portfolio', compact('pengalaman'));
    }
}
