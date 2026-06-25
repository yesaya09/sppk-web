<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilPerhitungan;
use App\Models\Rekomendasi;

class UserController extends Controller
{
    public function dashboard()
    {
        $riwayats = HasilPerhitungan::where('user_id', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();
                    
        return view('user.dashboard', compact('riwayats'));
    }

    public function panduan()
    {
        return view('user.panduan');
    }

    public function riwayat()
    {
        $riwayats = HasilPerhitungan::where('user_id', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
                    
        return view('user.riwayat', compact('riwayats'));
    }

    public function deleteRiwayat($id)
    {
        $riwayat = HasilPerhitungan::where('user_id', auth()->id())->findOrFail($id);
        $riwayat->delete(); // Soft delete because trait is used in Model
        
        return redirect()->route('user.riwayat')->with('success', 'Satu riwayat konsultasi berhasil dihapus.');
    }

    public function clearRiwayat()
    {
        HasilPerhitungan::where('user_id', auth()->id())->delete();
        
        return redirect()->route('user.riwayat')->with('success', 'Seluruh riwayat konsultasi berhasil dihapus.');
    }
}
