<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;


class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'komentar' => 'required|string|max:1000'
        ]);

        Ulasan::create([
            'nama' => $request->nama,
            'komentar' => $request->komentar
        ]);
        return redirect('/#ulasan');
    }
    public function edit(Ulasan $ulasan)
    {
        return view('ulasan.edit', compact('ulasan'));
    }
    public function update(Request $request, Ulasan $ulasan)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'komentar' => 'required|string|max:1000'
        ]);

        $ulasan->update([
            'nama' => $request->nama,
            'komentar' => $request->komentar,
            'created_at' => now()
        ]);

        return redirect('/#ulasan');
    }
    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();
        return redirect('/#ulasan');
    }
}
