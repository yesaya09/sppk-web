<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class AdminKriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::all();
        return view('admin.kriteria.index', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:kriterias,kode',
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'deskripsi' => 'nullable|string'
        ]);

        Kriteria::create($request->all());
        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode' => 'required|unique:kriterias,kode,'.$kriteria->id,
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'deskripsi' => 'nullable|string'
        ]);

        $kriteria->update($request->all());
        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function toggleStatus(Kriteria $kriteria)
    {
        $kriteria->status = $kriteria->status == 'aktif' ? 'nonaktif' : 'aktif';
        $kriteria->save();

        return redirect()->route('admin.kriteria.index')->with('success', 'Status kriteria berhasil diubah.');
    }
}
