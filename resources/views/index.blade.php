@extends('layouts.app')

@section('title', 'Dashboard SPK')

@section('content')
<div class="text-center mb-10 mt-6">
    <h1 class="text-3xl font-bold text-white mb-2 fade-in-up">Sistem Pendukung Keputusan (SPK)</h1>
    <h2 class="text-xl text-gradient font-semibold mb-2 fade-in-up delay-100">Pemilihan Karyawan Terbaik</h2>
    <p class="text-slate-400 fade-in-up delay-200">Kombinasi Metode SAW (Pembobotan Awal) & TOPSIS (Perankingan Akhir)</p>
</div>

<!-- FILTER PERIODE & EXPORT -->
<div class="glass-card rounded-2xl mb-8 p-6 flex flex-col md:flex-row justify-between items-center gap-4 fade-in-up delay-200">
    <form action="{{ route('spk.index') }}" method="GET" class="flex items-center gap-3 w-full md:w-auto">
        <label for="periode" class="text-slate-300 font-medium whitespace-nowrap">Filter Periode:</label>
        <select name="periode" id="periode" onchange="this.form.submit()" class="bg-slate-800/50 border border-slate-600/50 rounded-lg px-4 py-2 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Periode</option>
            @foreach($periodes ?? [] as $p)
                <option value="{{ $p }}" {{ (isset($selectedPeriode) && $selectedPeriode == $p) ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select>
    </form>
    
    <div class="flex gap-3 w-full md:w-auto">
        @if(isset($results) && count($results) > 0)
        <a href="{{ route('spk.export-pdf', ['periode' => $selectedPeriode ?? '']) }}" class="flex-1 md:flex-none text-center bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 px-5 py-2 rounded-lg font-medium transition-all">
            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
        </a>
        @endif
        <a href="{{ route('karyawan.index') }}" class="flex-1 md:flex-none text-center bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 border border-indigo-500/30 px-5 py-2 rounded-lg font-medium transition-all">
            <i class="fas fa-users mr-1"></i> Data Karyawan
        </a>
    </div>
</div>

<!-- HASIL PERANKINGAN -->
@if(isset($results) && count($results) > 0)

<!-- GRAFIK STATISTIK -->
<div class="glass-card rounded-2xl mb-8 p-6 fade-in-up delay-200">
    <h3 class="text-lg font-semibold text-white mb-4"><i class="fas fa-chart-bar mr-2 text-indigo-400"></i> Statistik 5 Karyawan Terbaik</h3>
    <div class="h-64 w-full">
        <canvas id="rankingChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const results = @json(array_slice($results, 0, 5));
        const labels = results.map(r => r.name);
        const data = results.map(r => r.score);
        
        const ctx = document.getElementById('rankingChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Preferensi (V)',
                    data: data,
                    backgroundColor: 'rgba(99, 102, 241, 0.5)',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                        ticks: { color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#e2e8f0' } }
                }
            }
        });
    });
</script>
<div class="glass-card rounded-2xl overflow-hidden mb-10 fade-in-up delay-300" id="resultSection">
    <div class="bg-white/5 border-b border-white/10 px-6 py-5 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-white flex items-center">
            <i class="fas fa-trophy mr-3 text-amber-400"></i> Hasil Perankingan
        </h2>
        <a href="{{ route('karyawan.index') }}" class="text-indigo-300 hover:text-white text-sm font-medium transition-colors bg-white/5 hover:bg-white/10 px-4 py-2 rounded-lg border border-white/10">
            Kelola Data <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/10 text-sm">
                        <th class="pb-4 font-semibold text-slate-400 text-center w-20 uppercase tracking-wider">Peringkat</th>
                        <th class="pb-4 font-semibold text-slate-400 uppercase tracking-wider">Nama Karyawan</th>
                        <th class="pb-4 font-semibold text-slate-400 text-center uppercase tracking-wider">Jarak D+</th>
                        <th class="pb-4 font-semibold text-slate-400 text-center uppercase tracking-wider">Jarak D-</th>
                        <th class="pb-4 font-bold text-white text-center text-base uppercase tracking-wider">Nilai Preferensi (V)</th>
                        <th class="pb-4 font-semibold text-slate-400 text-center uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $res)
                    @php
                        $isFirst = $index === 0;
                    @endphp
                    <tr class="border-b border-white/5 transition-all duration-300 hover:bg-white/5">
                        <td class="py-4 text-center">
                            @if($isFirst)
                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-white font-bold shadow-[0_0_15px_rgba(251,191,36,0.5)]">
                                    1
                                </div>
                            @else
                                <span class="font-medium text-slate-500">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td class="py-4">
                            <span class="font-semibold {{ $isFirst ? 'text-amber-400 text-lg' : 'text-slate-200' }}">
                                {{ $res['name'] }}
                            </span>
                        </td>
                        <td class="py-4 text-center text-sm text-slate-400 font-mono">{{ number_format($res['d_plus'], 4) }}</td>
                        <td class="py-4 text-center text-sm text-slate-400 font-mono">{{ number_format($res['d_minus'], 4) }}</td>
                        <td class="py-4 text-center">
                            <span class="font-bold text-lg {{ $isFirst ? 'text-amber-400' : 'text-emerald-400' }} font-mono">
                                {{ number_format($res['score'], 5) }}
                            </span>
                        </td>
                        <td class="py-4 text-center">
                            @if($isFirst)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 shadow-[0_0_10px_rgba(251,191,36,0.2)] animate-pulse">
                                    <i class="fas fa-star mr-1"></i> TERBAIK
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-white/5 text-slate-400 border border-white/10">
                                    Peserta
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-8 text-sm text-slate-400 bg-indigo-500/10 p-5 rounded-xl border border-indigo-500/20 flex items-start">
            <i class="fas fa-info-circle mt-0.5 mr-3 text-indigo-400 text-lg"></i> 
            <div class="leading-relaxed">
                <strong class="text-indigo-300">Keterangan:</strong><br>
                Nilai Preferensi (V) didapatkan dari perhitungan jarak Euclidean pada metode TOPSIS <code>D- / (D+ + D-)</code>. 
                Karyawan dengan nilai <strong class="text-white">V</strong> tertinggi berhak menjadi peringkat pertama.
            </div>
        </div>
    </div>
</div>
@else
<div class="glass-card rounded-2xl mb-10 p-12 text-center fade-in-up delay-300">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white/5 text-slate-500 mb-6 border border-white/10">
        <i class="fas fa-folder-open text-3xl"></i>
    </div>
    <h3 class="text-xl font-bold text-white mb-3">Belum Ada Data Karyawan</h3>
    <p class="text-slate-400 mb-8 max-w-md mx-auto leading-relaxed">Sistem Pendukung Keputusan memerlukan data karyawan beserta nilai kriteria (Hadir, Izin, Sakit, Alfa, Telat) untuk melakukan perhitungan.</p>
    <a href="{{ route('karyawan.create') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-medium py-3 px-8 rounded-full shadow-lg shadow-indigo-500/25 transition-all duration-300 hover:scale-105 inline-flex items-center border border-white/10">
        <i class="fas fa-plus mr-2"></i> Tambah Data Karyawan
    </a>
</div>
@endif

@endsection
