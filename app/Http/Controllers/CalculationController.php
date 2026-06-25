<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\VarietasPadi;
use App\Models\NilaiAlternatif;
use App\Models\HasilPerhitungan;
use App\Models\Rekomendasi;
use App\Models\BobotKriteria;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class CalculationController extends Controller
{
    public function index()
    {
        return view('user.hitung');
    }

    public function processMOORA(Request $request)
    {
        $kriterias = Kriteria::where('status', 'aktif')->get();
        $varietas = VarietasPadi::where('status', 'aktif')->get();
        $nilais = NilaiAlternatif::all()->keyBy(function($item) {
            return $item->varietas_padi_id . '-' . $item->kriteria_id;
        });

        // 1. Ambil Bobot Dasar AHP dari Admin
        $bobotDasar = BobotKriteria::all()->keyBy('kriteria_id');
        $weights = [];
        $originalWeights = [];
        
        $defaultWeight = 1 / max($kriterias->count(), 1);

        foreach ($kriterias as $k) {
            $w = isset($bobotDasar[$k->id]) ? $bobotDasar[$k->id]->bobot_global : $defaultWeight;
            $weights[$k->id] = $w;
            $originalWeights[$k->id] = $w;
        }

        // 2. Modifikasi Bobot Moderat (+0%, +10%, +20%) Berdasarkan Input Pengguna
        $inProd = $request->input('c1_produktivitas');
        $inKekeringan = $request->input('c2_kekeringan');
        $inBanjir = $request->input('c3_banjir');
        $inHama = $request->input('c4_hama');
        $inUmur = $request->input('c5_umur');
        $inAir = $request->input('c6_air');

        foreach ($kriterias as $k) {
            $multiplier = 1.0;

            if ($k->kode == 'C1') {
                if ($inProd == 'Sangat Tinggi') $multiplier += 0.20;
                elseif ($inProd == 'Tinggi') $multiplier += 0.10;
            }
            if ($k->kode == 'C2') {
                if ($inKekeringan == 'Tinggi') $multiplier += 0.20;
                elseif ($inKekeringan == 'Sedang') $multiplier += 0.10;
            }
            if ($k->kode == 'C3') {
                if ($inBanjir == 'Tinggi') $multiplier += 0.20;
                elseif ($inBanjir == 'Sedang') $multiplier += 0.10;
            }
            if ($k->kode == 'C4') {
                if ($inHama == 'Tinggi') $multiplier += 0.20;
                elseif ($inHama == 'Sedang') $multiplier += 0.10;
            }
            if ($k->kode == 'C5') {
                if ($inUmur == 'Cepat') $multiplier += 0.20;
                elseif ($inUmur == 'Sedang') $multiplier += 0.10;
            }
            if ($k->kode == 'C6') {
                // Kebutuhan air cost: Jika ketersediaan air terbatas, bobot 'kebutuhan air' (cost) dinaikkan agar varietas boros air kena penalti besar.
                if ($inAir == 'Terbatas') $multiplier += 0.20;
                elseif ($inAir == 'Cukup') $multiplier += 0.10;
            }

            $weights[$k->id] = $weights[$k->id] * $multiplier;
        }

        // Renormalisasi Bobot agar total kembali 1
        $totalWeight = array_sum($weights);
        foreach ($weights as $kId => $val) {
            $weights[$kId] = $val / $totalWeight;
        }

        // 3. MOORA Decision Matrix (X) & Denominator
        $decisionMatrix = [];
        $denominator = [];
        foreach($kriterias as $k) {
            $sumSq = 0;
            foreach($varietas as $v) {
                $key = $v->id . '-' . $k->id;
                $val = isset($nilais[$key]) ? $nilais[$key]->nilai : 0;
                $decisionMatrix[$v->id][$k->id] = $val;
                $sumSq += pow($val, 2);
            }
            $denominator[$k->id] = sqrt($sumSq);
        }

        // 4 & 5. Normalisasi MOORA & Matriks Ternormalisasi Terbobot (Yi)
        $mooraNorm = [];
        $mooraWeighted = [];
        $optimization = []; // Yi

        foreach($varietas as $v) {
            $sumBenefit = 0;
            $sumCost = 0;
            foreach($kriterias as $k) {
                $den = $denominator[$k->id] == 0 ? 1 : $denominator[$k->id];
                $norm = $decisionMatrix[$v->id][$k->id] / $den;
                $mooraNorm[$v->id][$k->id] = $norm;
                
                $weighted = $norm * $weights[$k->id];
                $mooraWeighted[$v->id][$k->id] = $weighted;

                if ($k->tipe == 'benefit') {
                    $sumBenefit += $weighted;
                } else {
                    $sumCost += $weighted;
                }
            }
            $yi = $sumBenefit - $sumCost;
            $optimization[$v->id] = $yi;
        }

        // Sort by Yi descending
        arsort($optimization);
        
        // Save full transparency trace to DB
        $hasil = HasilPerhitungan::create([
            'user_id' => auth()->id(),
            'data_json' => json_encode([
                'input_user' => [
                    'Produktivitas' => $inProd,
                    'Kekeringan' => $inKekeringan,
                    'Banjir' => $inBanjir,
                    'Hama & Penyakit' => $inHama,
                    'Umur Panen' => $inUmur,
                    'Ketersediaan Air' => $inAir
                ],
                'ahp' => [
                    'original_weights' => $originalWeights,
                    'adjusted_weights' => $weights,
                ],
                'moora' => [
                    'decision' => $decisionMatrix,
                    'normalized' => $mooraNorm,
                    'weighted' => $mooraWeighted,
                    'optimization' => $optimization
                ]
            ])
        ]);

        $rank = 1;
        foreach($optimization as $vId => $yi) {
            // Logika Alasan Kustom Berdasarkan Matriks Keputusan Varietas
            $reasons = [];
            $vScore = $decisionMatrix[$vId];
            
            // Loop through kriteria to analyze reasons
            foreach ($kriterias as $k) {
                $score = $vScore[$k->id] ?? 0;
                
                if ($k->kode == 'C1' && $score >= 4) {
                    $reasons[] = "Produktivitas tinggi dan kompetitif";
                }
                if ($k->kode == 'C2' && $score >= 4) {
                    $reasons[] = "Memiliki ketahanan yang kuat terhadap kondisi kekeringan";
                }
                if ($k->kode == 'C3' && $score >= 4) {
                    $reasons[] = "Adaptif dan tahan terhadap genangan air atau banjir";
                }
                if ($k->kode == 'C4' && $score >= 4) {
                    $reasons[] = "Tahan terhadap serangan hama dan penyakit utama";
                }
                if ($k->kode == 'C5' && $score >= 4) {
                    $reasons[] = "Memiliki umur panen yang relatif cepat (genjah)";
                }
                if ($k->kode == 'C6' && $score <= 2) {
                    // Karena cost, nilai 1 atau 2 berarti sangat irit air
                    $reasons[] = "Sangat efisien dan membutuhkan sedikit air";
                }
            }

            // Gabungkan alasan menjadi string dipisahkan '|' agar mudah di-explode di View
            $alasanText = count($reasons) > 0 ? implode('|', $reasons) : "Memiliki skor optimasi komprehensif yang stabil.";
            
            Rekomendasi::create([
                'hasil_perhitungan_id' => $hasil->id,
                'varietas_padi_id' => $vId,
                'nilai_optimasi' => $yi,
                'ranking' => $rank,
                'alasan' => $alasanText
            ]);
            $rank++;
        }

        return redirect()->route('user.hasil', $hasil->id);
    }

    public function showResult($id)
    {
        $hasil = HasilPerhitungan::findOrFail($id);
        if ($hasil->user_id != auth()->id() && auth()->user()->role != 'admin') {
            abort(403);
        }
        
        $data = json_decode($hasil->data_json, true);
        $rekomendasi = Rekomendasi::where('hasil_perhitungan_id', $id)->orderBy('ranking', 'asc')->get();
        $kriterias = Kriteria::all()->keyBy('id');
        $varietas = VarietasPadi::all()->keyBy('id');

        return view('user.hasil', compact('hasil', 'data', 'rekomendasi', 'kriterias', 'varietas'));
    }

    public function exportPdf($id)
    {
        $hasil = HasilPerhitungan::findOrFail($id);
        $data = json_decode($hasil->data_json, true);
        $rekomendasi = Rekomendasi::where('hasil_perhitungan_id', $id)->orderBy('ranking', 'asc')->get();
        $kriterias = Kriteria::all()->keyBy('id');
        $varietas = VarietasPadi::all()->keyBy('id');

        $pdf = PDF::loadView('user.pdf', compact('hasil', 'data', 'rekomendasi', 'kriterias', 'varietas'));
        return $pdf->download('Laporan_SPK_Padi_'.$id.'.pdf');
    }
}
