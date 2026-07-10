<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function calculate(Request $request)
    {
        $employees = $request->input('employees');

        if (!$employees || count($employees) === 0) {
            return back()->with('error', 'Silakan masukkan minimal 1 data karyawan.');
        }

        // Bobot Kriteria (Persentase dikonversi ke desimal)
        // C1 (Hadir) - Benefit : 0.40
        // C2 (Izin)  - Cost    : 0.15
        // C3 (Sakit) - Cost    : 0.10
        // C4 (Alfa)  - Cost    : 0.25
        // C5 (Telat) - Cost    : 0.10
        $weights = [
            'hadir' => 0.40,
            'izin'  => 0.15,
            'sakit' => 0.10,
            'alfa'  => 0.25,
            'telat' => 0.10,
        ];

        // 1. Mencari Nilai Min/Max untuk Normalisasi SAW
        $maxHadir = max(array_column($employees, 'hadir'));
        $minIzin  = min(array_column($employees, 'izin'));
        $minSakit = min(array_column($employees, 'sakit'));
        $minAlfa  = min(array_column($employees, 'alfa'));
        $minTelat = min(array_column($employees, 'telat'));

        // 2. Normalisasi Matriks (SAW) -> Matrix R
        $matrixR = [];
        foreach ($employees as $emp) {
            // Benefit: Nilai / Max
            $rHadir = $maxHadir != 0 ? $emp['hadir'] / $maxHadir : 0;
            
            // Cost: Min / Nilai
            // Jika nilai 0, kita beri poin maksimal (1) karena itu adalah cost terbaik (tidak pernah izin/sakit/alfa/telat)
            $rIzin  = $emp['izin'] == 0 ? 1 : $minIzin / $emp['izin'];
            $rSakit = $emp['sakit'] == 0 ? 1 : $minSakit / $emp['sakit'];
            $rAlfa  = $emp['alfa'] == 0 ? 1 : $minAlfa / $emp['alfa'];
            $rTelat = $emp['telat'] == 0 ? 1 : $minTelat / $emp['telat'];

            $matrixR[] = [
                'name'  => $emp['name'],
                'hadir' => $rHadir,
                'izin'  => $rIzin,
                'sakit' => $rSakit,
                'alfa'  => $rAlfa,
                'telat' => $rTelat,
            ];
        }

        // 3. Matriks Keputusan Ternormalisasi Terbobot (TOPSIS) -> Matrix Y = R * W
        $matrixY = [];
        foreach ($matrixR as $r) {
            $matrixY[] = [
                'name'  => $r['name'],
                'hadir' => $r['hadir'] * $weights['hadir'],
                'izin'  => $r['izin']  * $weights['izin'],
                'sakit' => $r['sakit'] * $weights['sakit'],
                'alfa'  => $r['alfa']  * $weights['alfa'],
                'telat' => $r['telat'] * $weights['telat'],
            ];
        }

        // 4. Menentukan Solusi Ideal Positif (A+) dan Negatif (A-)
        // PENTING: Karena tahap 2 (SAW) sudah menormalisasi nilai Cost secara terbalik (Min/Nilai), 
        // maka semua kriteria di Matrix Y sekarang bersifat "Benefit" (semakin besar nilainya, semakin baik).
        // Oleh karena itu, A+ adalah nilai Maximum dari tiap kolom, dan A- adalah Minimum.
        $aPlus = [
            'hadir' => max(array_column($matrixY, 'hadir')),
            'izin'  => max(array_column($matrixY, 'izin')),
            'sakit' => max(array_column($matrixY, 'sakit')),
            'alfa'  => max(array_column($matrixY, 'alfa')),
            'telat' => max(array_column($matrixY, 'telat')),
        ];

        $aMinus = [
            'hadir' => min(array_column($matrixY, 'hadir')),
            'izin'  => min(array_column($matrixY, 'izin')),
            'sakit' => min(array_column($matrixY, 'sakit')),
            'alfa'  => min(array_column($matrixY, 'alfa')),
            'telat' => min(array_column($matrixY, 'telat')),
        ];

        // 5. Menghitung Jarak Solusi Ideal Positif (D+) & Negatif (D-) serta Nilai Preferensi (V)
        $results = [];
        foreach ($matrixY as $idx => $y) {
            // Jarak D+
            $dPlus = sqrt(
                pow($aPlus['hadir'] - $y['hadir'], 2) +
                pow($aPlus['izin'] - $y['izin'], 2) +
                pow($aPlus['sakit'] - $y['sakit'], 2) +
                pow($aPlus['alfa'] - $y['alfa'], 2) +
                pow($aPlus['telat'] - $y['telat'], 2)
            );
            
            // Jarak D-
            $dMinus = sqrt(
                pow($y['hadir'] - $aMinus['hadir'], 2) +
                pow($y['izin'] - $aMinus['izin'], 2) +
                pow($y['sakit'] - $aMinus['sakit'], 2) +
                pow($y['alfa'] - $aMinus['alfa'], 2) +
                pow($y['telat'] - $aMinus['telat'], 2)
            );
            
            // Nilai Kedekatan Relatif (V) = D- / (D+ + D-)
            $v = ($dPlus + $dMinus) == 0 ? 0 : $dMinus / ($dPlus + $dMinus);
            
            $results[] = [
                'name'    => $y['name'],
                'd_plus'  => $dPlus,
                'd_minus' => $dMinus,
                'score'   => $v,
                'original'=> $employees[$idx]
            ];
        }

        // 6. Melakukan Perankingan berdasarkan nilai V (tertinggi ke terendah)
        usort($results, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return view('index', compact('results', 'employees'));
    }
}
