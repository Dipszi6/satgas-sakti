<?php

namespace App\Http\Controllers;

use App\Models\ArtikelKb;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $terbaru = ArtikelKb::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('welcome', compact('terbaru'));
    }
}