<?php

namespace App\Http\Controllers;

use App\Support\Faq;
use Illuminate\Support\Str;

class FaqController extends Controller
{
    public function __invoke()
    {
        $daftar = collect(Faq::daftar())
            ->map(fn($f) => $f + [
                'html' => Faq::html($f['a']),
                'teks' => Str::lower($f['q'] . ' ' . strip_tags($f['a'])),
            ])
            ->values();

        return view('faq', [
            'daftar'   => $daftar,
            'kelompok' => Faq::kelompok(),
            'kontak'   => config('satgas.kontak'),
        ]);
    }
}
