@extends('layouts.app')

@section('title', 'Edit Data Karyawan')

@section('content')
<div class="glass-card rounded-2xl overflow-hidden mb-10 max-w-3xl mx-auto fade-in-up">
    <div class="bg-white/5 border-b border-white/10 px-6 py-5 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-white">
            <i class="fas fa-edit mr-2 text-indigo-400"></i> Edit Data Karyawan
        </h2>
        <a href="{{ route('karyawan.index') }}" class="text-slate-400 hover:text-white font-medium text-sm transition-colors bg-white/5 hover:bg-white/10 px-3 py-1.5 rounded-lg border border-white/10">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
    
    <div class="p-6">
        <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Karyawan</label>
                    <input type="text" name="name" id="name" value="{{ $karyawan->name }}" required class="w-full bg-slate-800/50 border border-slate-600/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500">
                </div>
                <div>
                    <label for="periode" class="block text-sm font-medium text-slate-300 mb-2">Periode Penilaian</label>
                    <input type="text" name="periode" id="periode" value="{{ $karyawan->periode }}" required class="w-full bg-slate-800/50 border border-slate-600/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @foreach($kriterias as $kriteria)
                @php
                    $nilai = $karyawanKriterias[$kriteria->id] ?? '';
                @endphp
                <div>
                    <label for="kriteria_{{ $kriteria->id }}" class="block text-sm font-medium text-slate-300 mb-2">
                        {{ $kriteria->nama_kriteria }}
                        <span class="text-xs font-normal ml-1 px-2 py-0.5 rounded-md border {{ $kriteria->tipe == 'benefit' ? 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20' : 'text-rose-400 bg-rose-500/10 border-rose-500/20' }}">
                            ({{ ucfirst($kriteria->tipe) }})
                        </span>
                    </label>
                    <input type="number" name="kriterias[{{ $kriteria->id }}]" id="kriteria_{{ $kriteria->id }}" value="{{ $nilai }}" min="0" required class="w-full bg-slate-800/50 border border-slate-600/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500" placeholder="Masukkan jumlah {{ strtolower($kriteria->nama_kriteria) }} per bulan">
                </div>
                @endforeach
            </div>

            <div class="flex justify-end pt-5 border-t border-white/10">
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold py-3 px-8 rounded-xl shadow-lg shadow-indigo-500/25 transition-all duration-300 hover:scale-105 flex items-center">
                    <i class="fas fa-save mr-2"></i> Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
