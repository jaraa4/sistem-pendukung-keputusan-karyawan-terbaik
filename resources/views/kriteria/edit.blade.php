@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="glass-card rounded-2xl overflow-hidden mb-10 fade-in-up">
    <div class="bg-white/5 border-b border-white/10 px-6 py-5">
        <h2 class="text-lg font-semibold text-white">
            <i class="fas fa-edit mr-2 text-indigo-400"></i> Edit Kriteria: {{ $kriteria->nama_kriteria }}
        </h2>
    </div>
    <div class="p-6">
        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label for="nama_kriteria" class="block text-sm font-medium text-slate-300 mb-2">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria" id="nama_kriteria" value="{{ $kriteria->nama_kriteria }}" required class="w-full bg-slate-800/50 border border-slate-600/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500">
                </div>
                <div>
                    <label for="tipe" class="block text-sm font-medium text-slate-300 mb-2">Tipe Kriteria</label>
                    <div class="relative">
                        <select name="tipe" id="tipe" required class="w-full bg-slate-800/50 border border-slate-600/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                            <option value="benefit" {{ $kriteria->tipe == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost" {{ $kriteria->tipe == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="bobot" class="block text-sm font-medium text-slate-300 mb-2">Bobot (Desimal)</label>
                    <input type="number" step="0.01" min="0" max="1" name="bobot" id="bobot" value="{{ $kriteria->bobot }}" required class="w-full bg-slate-800/50 border border-slate-600/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder-slate-500">
                </div>
            </div>

            <div class="flex justify-end pt-5 border-t border-white/10">
                <a href="{{ route('kriteria.index') }}" class="text-slate-400 hover:text-white mr-4 py-2.5 px-5 rounded-lg border border-white/10 hover:bg-white/5 transition">Batal</a>
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-medium py-2.5 px-8 rounded-lg shadow-lg shadow-indigo-500/25 transition-all duration-300 flex items-center">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
