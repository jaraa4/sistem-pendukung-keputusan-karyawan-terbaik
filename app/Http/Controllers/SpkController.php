<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode');
        
        $periodes = Karyawan::select('periode')->distinct()->whereNotNull('periode')->pluck('periode');

        $query = Karyawan::with('kriterias');
        if ($periode) {
            $query->where('periode', $periode);
        }
        
        $employees = $query->get();
        $kriterias = Kriteria::all();

        if ($employees->isEmpty() || $kriterias->isEmpty()) {
            return view('index', ['results' => [], 'employees' => [], 'periodes' => $periodes, 'selectedPeriode' => $periode]);
        }

        $results = $this->calculateSPK($employees, $kriterias);
        $selectedPeriode = $periode;

        return view('index', compact('results', 'employees', 'periodes', 'selectedPeriode'));
    }

    public function exportPdf(Request $request)
    {
        $periode = $request->input('periode');
        $query = Karyawan::with('kriterias');
        if ($periode) {
            $query->where('periode', $periode);
        }
        
        $employees = $query->get();
        $kriterias = Kriteria::all();

        if ($employees->isEmpty() || $kriterias->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data untuk diekspor.');
        }

        $results = $this->calculateSPK($employees, $kriterias);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('spk.pdf', compact('results', 'periode'));
        
        $filename = 'Laporan_SPK_' . ($periode ? str_replace(' ', '_', $periode) : 'Semua_Periode') . '.pdf';
        return $pdf->download($filename);
    }

    private function calculateSPK($employees, $kriterias)
    {
        $minMax = [];
        foreach ($kriterias as $kriteria) {
            $kId = $kriteria->id;
            $allValues = $employees->map(function($emp) use ($kId) {
                $k = $emp->kriterias->where('id', $kId)->first();
                return $k ? $k->pivot->nilai : 0;
            })->toArray();
            
            $minMax[$kId] = [
                'max' => empty($allValues) ? 0 : max($allValues),
                'min' => empty($allValues) ? 0 : min($allValues),
            ];
        }

        $matrixR = [];
        foreach ($employees as $emp) {
            $rRow = ['name' => $emp->name, 'id' => $emp->id, 'periode' => $emp->periode];
            foreach ($kriterias as $kriteria) {
                $kId = $kriteria->id;
                $k = $emp->kriterias->where('id', $kId)->first();
                $nilai = $k ? $k->pivot->nilai : 0;
                
                if ($kriteria->tipe == 'benefit') {
                    $rRow[$kId] = $minMax[$kId]['max'] != 0 ? $nilai / $minMax[$kId]['max'] : 0;
                } else {
                    $rRow[$kId] = $nilai == 0 ? 1 : $minMax[$kId]['min'] / $nilai;
                }
            }
            $matrixR[] = $rRow;
        }

        $matrixY = [];
        foreach ($matrixR as $r) {
            $yRow = ['name' => $r['name'], 'id' => $r['id'], 'periode' => $r['periode']];
            foreach ($kriterias as $kriteria) {
                $kId = $kriteria->id;
                $yRow[$kId] = $r[$kId] * $kriteria->bobot;
            }
            $matrixY[] = $yRow;
        }

        $aPlus = [];
        $aMinus = [];
        foreach ($kriterias as $kriteria) {
            $kId = $kriteria->id;
            if (empty($matrixY)) continue;
            $aPlus[$kId] = max(array_column($matrixY, $kId));
            $aMinus[$kId] = min(array_column($matrixY, $kId));
        }

        $results = [];
        foreach ($matrixY as $idx => $y) {
            $dPlusSum = 0;
            $dMinusSum = 0;
            foreach ($kriterias as $kriteria) {
                $kId = $kriteria->id;
                $dPlusSum += pow($aPlus[$kId] - $y[$kId], 2);
                $dMinusSum += pow($y[$kId] - $aMinus[$kId], 2);
            }
            
            $dPlus = sqrt($dPlusSum);
            $dMinus = sqrt($dMinusSum);
            
            $v = ($dPlus + $dMinus) == 0 ? 0 : $dMinus / ($dPlus + $dMinus);
            
            $results[] = [
                'id'      => $y['id'],
                'name'    => $y['name'],
                'periode' => $y['periode'],
                'd_plus'  => $dPlus,
                'd_minus' => $dMinus,
                'score'   => $v,
                'original'=> $employees[$idx]
            ];
        }

        usort($results, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $results;
    }
}
