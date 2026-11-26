<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;

class WisataController extends Controller
{
    public function index()
{
    $ulasan = \App\Models\Ulasan::latest()->get();

    return view('home', compact('ulasan'));
}
}
