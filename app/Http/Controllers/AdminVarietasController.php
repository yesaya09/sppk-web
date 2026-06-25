<?php

namespace App\Http\Controllers;

use App\Models\VarietasPadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminVarietasController extends Controller
{
    public function index()
    {
        $varietas = VarietasPadi::all();
        return view('admin.varietas.index', compact('varietas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tahun_rilis' => 'nullable|string|max:50',
            'asal_varietas' => 'nullable|string|max:255',
            'produktivitas' => 'nullable|string|max:255',
            'umur_panen' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('varietas', 'public');
            $data['gambar'] = $path;
        }

        VarietasPadi::create($data);
        return redirect()->route('admin.varietas.index')->with('success', 'Varietas berhasil ditambahkan.');
    }

    public function update(Request $request, VarietasPadi $varieta) // Param matching resource name
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tahun_rilis' => 'nullable|string|max:50',
            'asal_varietas' => 'nullable|string|max:255',
            'produktivitas' => 'nullable|string|max:255',
            'umur_panen' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($varieta->gambar && Storage::disk('public')->exists($varieta->gambar)) {
                Storage::disk('public')->delete($varieta->gambar);
            }
            
            $path = $request->file('gambar')->store('varietas', 'public');
            $data['gambar'] = $path;
        }

        $varieta->update($data);
        return redirect()->route('admin.varietas.index')->with('success', 'Varietas berhasil diperbarui.');
    }

    public function toggleStatus(VarietasPadi $varieta)
    {
        $varieta->status = $varieta->status == 'aktif' ? 'nonaktif' : 'aktif';
        $varieta->save();

        return redirect()->route('admin.varietas.index')->with('success', 'Status varietas berhasil diubah.');
    }
}
