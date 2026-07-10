<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('kriterias')->get();
        $kriterias = \App\Models\Kriteria::all();
        return view('karyawan.index', compact('karyawans', 'kriterias'));
    }

    public function create()
    {
        $kriterias = \App\Models\Kriteria::all();
        return view('karyawan.create', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'kriterias' => 'required|array',
            'kriterias.*' => 'required|numeric',
        ]);

        $karyawan = Karyawan::create([
            'name' => $request->name,
            'periode' => $request->periode
        ]);

        if ($request->has('kriterias')) {
            foreach ($request->kriterias as $kriteriaId => $nilai) {
                $karyawan->kriterias()->attach($kriteriaId, ['nilai' => $nilai]);
            }
        }

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        $kriterias = \App\Models\Kriteria::all();
        // Memudahkan pemanggilan nilai di view
        $karyawanKriterias = $karyawan->kriterias->pluck('pivot.nilai', 'id')->toArray();
        return view('karyawan.edit', compact('karyawan', 'kriterias', 'karyawanKriterias'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'kriterias' => 'required|array',
            'kriterias.*' => 'required|numeric',
        ]);

        $karyawan->update([
            'name' => $request->name,
            'periode' => $request->periode
        ]);

        if ($request->has('kriterias')) {
            $syncData = [];
            foreach ($request->kriterias as $kriteriaId => $nilai) {
                $syncData[$kriteriaId] = ['nilai' => $nilai];
            }
            $karyawan->kriterias()->sync($syncData);
        }

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
