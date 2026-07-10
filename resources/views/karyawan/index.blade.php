@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="flex justify-between items-center mb-8 fade-in-up">
    <div>
        <h1 class="text-2xl font-bold text-white mb-1">Manajemen Data Karyawan</h1>
        <p class="text-slate-400 text-sm">Kelola data absensi karyawan untuk perhitungan SPK</p>
    </div>
    <a href="{{ route('karyawan.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-medium py-2 px-5 rounded-lg shadow-lg shadow-indigo-500/25 transition-all duration-300 hover:scale-105 inline-flex items-center border border-white/10">
        <i class="fas fa-plus mr-2"></i> Tambah Data
    </a>
</div>

<div class="glass-card rounded-2xl overflow-hidden mb-10 fade-in-up delay-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-white/10 text-sm bg-white/5">
                    <th class="py-4 px-6 font-semibold text-slate-400 w-16 text-center">No</th>
                    <th class="py-4 px-6 font-semibold text-slate-400">Periode</th>
                    <th class="py-4 px-6 font-semibold text-slate-400">Nama Karyawan</th>
                    @foreach($kriterias as $kriteria)
                    <th class="py-4 px-6 font-semibold {{ $kriteria->tipe == 'benefit' ? 'text-emerald-400' : 'text-rose-400' }} text-center">
                        {{ $kriteria->nama_kriteria }} ({{ $kriteria->tipe == 'benefit' ? 'B' : 'C' }})
                    </th>
                    @endforeach
                    <th class="py-4 px-6 font-semibold text-slate-400 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawans as $index => $karyawan)
                <tr class="border-b border-white/5 transition-all duration-300 hover:bg-white/5">
                    <td class="py-3 px-6 text-center text-slate-500 font-medium">{{ $index + 1 }}</td>
                    <td class="py-3 px-6 font-medium text-slate-300">{{ $karyawan->periode }}</td>
                    <td class="py-3 px-6 font-semibold text-slate-200">{{ $karyawan->name }}</td>
                    @foreach($kriterias as $kriteria)
                        @php
                            $nilaiPivot = $karyawan->kriterias->where('id', $kriteria->id)->first();
                            $nilai = $nilaiPivot ? $nilaiPivot->pivot->nilai : '-';
                        @endphp
                        <td class="py-3 px-6 text-center text-slate-300">{{ $nilai }}</td>
                    @endforeach
                    <td class="py-3 px-6 text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="text-indigo-400 hover:text-indigo-300 bg-indigo-500/10 hover:bg-indigo-500/20 p-2 rounded-lg transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data karyawan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 bg-rose-500/10 hover:bg-rose-500/20 p-2 rounded-lg transition" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-12 text-center text-slate-500">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/5 mb-4 border border-white/10">
                            <i class="fas fa-inbox text-2xl"></i>
                        </div>
                        <p>Belum ada data karyawan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
