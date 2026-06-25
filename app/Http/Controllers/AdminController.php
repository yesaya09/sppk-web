<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\VarietasPadi;
use App\Models\NilaiAlternatif;
use App\Models\BobotKriteria;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalVarietas = VarietasPadi::count();
        $totalKriteria = Kriteria::count();
        $totalUsers = \App\Models\User::where('role', 'user')->count();
        
        return view('admin.dashboard', compact('totalVarietas', 'totalKriteria', 'totalUsers'));
    }

    public function nilai()
    {
        // Only load active kriterias and varietas for assigning values
        $varietas = VarietasPadi::where('status', 'aktif')->get();
        $kriterias = Kriteria::where('status', 'aktif')->get();
        $nilais = NilaiAlternatif::all()->keyBy(function($item) {
            return $item->varietas_padi_id . '-' . $item->kriteria_id;
        });

        return view('admin.nilai', compact('varietas', 'kriterias', 'nilais'));
    }

    public function saveNilai(Request $request)
    {
        $data = $request->input('nilai'); // Array: [varietas_id][kriteria_id] = value
        
        if ($data) {
            foreach ($data as $varietasId => $kriteriaData) {
                foreach ($kriteriaData as $kriteriaId => $nilai) {
                    NilaiAlternatif::updateOrCreate(
                        [
                            'varietas_padi_id' => $varietasId,
                            'kriteria_id' => $kriteriaId,
                        ],
                        [
                            'nilai' => $nilai
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Nilai alternatif berhasil disimpan!');
    }

    public function kelolaAhp()
    {
        // Only load active kriterias for AHP weighting
        $kriterias = Kriteria::where('status', 'aktif')->get();
        $bobots = BobotKriteria::all()->keyBy('kriteria_id');
        return view('admin.ahp', compact('kriterias', 'bobots'));
    }

    public function saveAhp(Request $request)
    {
        $kriterias = Kriteria::where('status', 'aktif')->get();
        $matrix = [];
        $ahpInput = $request->input('ahp'); // [k1][k2] = value
        
        // Build Pairwise Comparison Matrix
        foreach($kriterias as $k1) {
            foreach($kriterias as $k2) {
                if ($k1->id == $k2->id) {
                    $matrix[$k1->id][$k2->id] = 1;
                } else {
                    if (isset($ahpInput[$k1->id][$k2->id])) {
                        $matrix[$k1->id][$k2->id] = (float) $ahpInput[$k1->id][$k2->id];
                        $matrix[$k2->id][$k1->id] = 1 / (float) $ahpInput[$k1->id][$k2->id];
                    }
                }
            }
        }

        // 1. Sum Columns
        $colSum = [];
        foreach($kriterias as $k2) {
            $sum = 0;
            foreach($kriterias as $k1) {
                $sum += $matrix[$k1->id][$k2->id];
            }
            $colSum[$k2->id] = $sum;
        }

        // 2. Normalize Matrix & Get Eigen Vector (Weights)
        $weights = [];
        foreach($kriterias as $k1) {
            $rowSum = 0;
            foreach($kriterias as $k2) {
                $rowSum += $matrix[$k1->id][$k2->id] / $colSum[$k2->id];
            }
            $weights[$k1->id] = $rowSum / count($kriterias);
        }

        // Save weights to database
        foreach ($weights as $kId => $w) {
            BobotKriteria::updateOrCreate(
                ['kriteria_id' => $kId],
                ['bobot_global' => $w]
            );
        }

        return redirect()->back()->with('success', 'Bobot AHP berhasil dihitung dan disimpan secara global!');
    }
}
