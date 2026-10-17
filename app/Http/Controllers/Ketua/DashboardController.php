<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('ketua.dashboard');
    }
}