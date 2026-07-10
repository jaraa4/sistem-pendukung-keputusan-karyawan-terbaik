@extends('layouts.app')

@section('title', 'Manajemen Kriteria')

@section('content')
<div class="glass-card rounded-2xl overflow-hidden mb-10 fade-in-up">
    <div class="bg-white/5 border-b border-white/10 px-6 py-5 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-white">
            <i class="fas fa-list mr-2 text-indigo-400"></i> Data Kriteria
        </h2>
        <a href="{{ route('kriteria.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-medium py-2 px-4 rounded-lg shadow-lg shadow-indigo-500/25 transition-all duration-300 flex items-center text-sm">
            <i class="fas fa-plus mr-1.5"></i> Tambah Kriteria
        </a>
    </div>
    
    <div class="p-6">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-6 flex items-center">
                <i class="fas fa-check-circle mr-3 text-lg"></i> {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/10 text-sm">
                        <th class="pb-4 font-semibold text-slate-400 w-16 text-center uppercase tracking-wider">No</th>
                        <th class="pb-4 font-semibold text-slate-400 uppercase tracking-wider">Nama Kriteria</th>
                        <th class="pb-4 font-semibold text-slate-400 text-center uppercase tracking-wider">Tipe</th>
                        <th class="pb-4 font-semibold text-slate-400 text-center uppercase tracking-wider">Bobot</th>
                        <th class="pb-4 font-semibold text-slate-400 text-center uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $index => $kriteria)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="py-4 text-center text-slate-400">{{ $index + 1 }}</td>
                        <td class="py-4 font-medium text-slate-200">{{ $kriteria->nama_kriteria }}</td>
                        <td class="py-4 text-center">
                            @if($kriteria->tipe == 'benefit')
                                <span class="text-xs text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded-md border border-emerald-500/20">Benefit</span>
                            @else
                                <span class="text-xs text-rose-400 bg-rose-500/10 px-2 py-1 rounded-md border border-rose-500/20">Cost</span>
                            @endif
                        </td>
                        <td class="py-4 text-center text-slate-300 font-mono">{{ $kriteria->bobot }}</td>
                        <td class="py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('kriteria.edit', $kriteria->id) }}" class="text-indigo-400 hover:text-indigo-300 bg-indigo-400/10 hover:bg-indigo-400/20 w-8 h-8 rounded-lg flex items-center justify-center transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('kriteria.destroy', $kriteria->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini? (Data penilaian karyawan yang terkait kriteria ini akan ikut terhapus)')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 bg-rose-400/10 hover:bg-rose-400/20 w-8 h-8 rounded-lg flex items-center justify-center transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-4xl mb-3 text-slate-600"></i>
                                <p>Belum ada data kriteria.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
