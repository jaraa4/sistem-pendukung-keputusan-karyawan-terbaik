<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Karyawan Terbaik - SAW & TOPSIS</title>
    <!-- Menggunakan TailwindCSS CDN untuk Styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen pb-12">

<div class="max-w-6xl mx-auto px-4 pt-10">
    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Sistem Pendukung Keputusan (SPK)</h1>
        <h2 class="text-xl text-indigo-600 font-semibold mb-2">Pemilihan Karyawan Terbaik</h2>
        <p class="text-slate-500">Kombinasi Metode SAW (Pembobotan Awal) & TOPSIS (Perankingan Akhir)</p>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- FORM INPUT DATA -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-10">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-users-cog mr-2 text-indigo-600"></i> Data Karyawan & Absensi
            </h2>
            <button type="button" onclick="addRow()" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-sm transition">
                <i class="fas fa-plus mr-1"></i> Tambah Baris
            </button>
        </div>
        
        <div class="p-6">
            <form action="{{ route('spk.calculate') }}" method="POST" id="spkForm">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="employeeTable">
                        <thead>
                            <tr class="border-b border-slate-200 text-sm">
                                <th class="pb-3 font-semibold text-slate-600 w-12 text-center">No</th>
                                <th class="pb-3 font-semibold text-slate-600 min-w-[200px]">Nama Karyawan</th>
                                <th class="pb-3 font-semibold text-slate-600">Hadir <span class="text-xs font-normal text-emerald-600 block">(Benefit, 40%)</span></th>
                                <th class="pb-3 font-semibold text-slate-600">Izin <span class="text-xs font-normal text-rose-600 block">(Cost, 15%)</span></th>
                                <th class="pb-3 font-semibold text-slate-600">Sakit <span class="text-xs font-normal text-rose-600 block">(Cost, 10%)</span></th>
                                <th class="pb-3 font-semibold text-slate-600">Alfa <span class="text-xs font-normal text-rose-600 block">(Cost, 25%)</span></th>
                                <th class="pb-3 font-semibold text-slate-600">Telat <span class="text-xs font-normal text-rose-600 block">(Cost, 10%)</span></th>
                                <th class="pb-3 font-semibold text-slate-600 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @if(isset($employees) && count($employees) > 0)
                                <!-- Re-populate form on calculation -->
                                @foreach($employees as $idx => $emp)
                                <tr class="border-b border-slate-100 row-item transition-all hover:bg-slate-50">
                                    <td class="py-3 text-center text-slate-500 row-number font-medium">{{ $idx + 1 }}</td>
                                    <td class="py-3 pr-4">
                                        <input type="text" name="employees[{{$idx}}][name]" value="{{ $emp['name'] }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    </td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$idx}}][hadir]" value="{{ $emp['hadir'] }}" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$idx}}][izin]" value="{{ $emp['izin'] }}" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$idx}}][sakit]" value="{{ $emp['sakit'] }}" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$idx}}][alfa]" value="{{ $emp['alfa'] }}" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$idx}}][telat]" value="{{ $emp['telat'] }}" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 text-center">
                                        <button type="button" onclick="removeRow(this)" class="text-rose-500 hover:text-rose-700 transition p-2 bg-rose-50 hover:bg-rose-100 rounded-lg"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <!-- Default Empty Rows -->
                                @for($i = 0; $i < 3; $i++)
                                <tr class="border-b border-slate-100 row-item transition-all hover:bg-slate-50">
                                    <td class="py-3 text-center text-slate-500 row-number font-medium">{{ $i + 1 }}</td>
                                    <td class="py-3 pr-4">
                                        <input type="text" name="employees[{{$i}}][name]" placeholder="Karyawan {{ $i + 1 }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    </td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$i}}][hadir]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$i}}][izin]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$i}}][sakit]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$i}}][alfa]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 pr-4"><input type="number" name="employees[{{$i}}][telat]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
                                    <td class="py-3 text-center">
                                        <button type="button" onclick="removeRow(this)" class="text-rose-500 hover:text-rose-700 transition p-2 bg-rose-50 hover:bg-rose-100 rounded-lg"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                                @endfor
                            @endif
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition flex items-center">
                        <i class="fas fa-calculator mr-2"></i> Proses Perhitungan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- HASIL PERANKINGAN -->
    @if(isset($results) && count($results) > 0)
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-10" id="resultSection">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-slate-800">
                <i class="fas fa-trophy mr-2 text-amber-500"></i> Hasil Perankingan (Skor Tertinggi - Terendah)
            </h2>
        </div>
        
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-slate-200 text-sm">
                            <th class="pb-3 font-semibold text-slate-600 text-center w-20">Peringkat</th>
                            <th class="pb-3 font-semibold text-slate-600">Nama Karyawan</th>
                            <th class="pb-3 font-semibold text-slate-600 text-center">Jarak D+</th>
                            <th class="pb-3 font-semibold text-slate-600 text-center">Jarak D-</th>
                            <th class="pb-3 font-bold text-slate-800 text-center text-base">Nilai Preferensi (V)</th>
                            <th class="pb-3 font-semibold text-slate-600 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $index => $res)
                        @php
                            $isFirst = $index === 0;
                        @endphp
                        <tr class="border-b border-slate-100 transition {{ $isFirst ? 'bg-amber-50/70 hover:bg-amber-100/50' : 'hover:bg-slate-50' }}">
                            <td class="py-4 text-center">
                                @if($isFirst)
                                    <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-400 text-white font-bold shadow-sm">
                                        1
                                    </div>
                                @else
                                    <span class="font-medium text-slate-500">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="py-4">
                                <span class="font-semibold {{ $isFirst ? 'text-amber-700 text-lg' : 'text-slate-800' }}">
                                    {{ $res['name'] }}
                                </span>
                            </td>
                            <td class="py-4 text-center text-sm text-slate-500">{{ number_format($res['d_plus'], 4) }}</td>
                            <td class="py-4 text-center text-sm text-slate-500">{{ number_format($res['d_minus'], 4) }}</td>
                            <td class="py-4 text-center">
                                <span class="font-bold text-lg {{ $isFirst ? 'text-amber-600' : 'text-emerald-600' }}">
                                    {{ number_format($res['score'], 5) }}
                                </span>
                            </td>
                            <td class="py-4 text-center">
                                @if($isFirst)
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300 shadow-sm animate-pulse">
                                        <i class="fas fa-star mr-1 text-amber-500"></i> KARYAWAN TERBAIK
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                        Peserta
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 text-sm text-slate-600 bg-blue-50 p-4 rounded-lg border border-blue-100 flex items-start">
                <i class="fas fa-info-circle mt-0.5 mr-2 text-blue-500"></i> 
                <div>
                    <strong>Keterangan:</strong><br>
                    Nilai Preferensi (V) didapatkan dari perhitungan jarak Euclidean pada metode TOPSIS <code>D- / (D+ + D-)</code>. 
                    Karyawan dengan nilai <strong>V</strong> tertinggi berhak menjadi peringkat pertama (Karyawan Terbaik).
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Otomatis scroll ke hasil perankingan jika ada
        document.addEventListener('DOMContentLoaded', function() {
            const resultSection = document.getElementById('resultSection');
            if(resultSection) {
                resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    </script>
    @endif
</div>

<!-- JAVASCRIPT UNTUK FORM DINAMIS -->
<script>
    // Update nomor urut dan indeks array name saat baris ditambah/dihapus
    function updateRowNumbers() {
        const rows = document.querySelectorAll('#tableBody .row-item');
        rows.forEach((row, index) => {
            // Update Nomor
            row.querySelector('.row-number').textContent = index + 1;
            
            // Update Name Attributes untuk Array PHP
            const inputs = row.querySelectorAll('input');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if(name) {
                    // Merubah index lama menjadi index baru. Format: employees[0][hadir] -> employees[index][hadir]
                    const newName = name.replace(/employees\[\d+\]/, `employees[${index}]`);
                    input.setAttribute('name', newName);
                }
            });
        });
    }

    // Fungsi Tambah Baris
    function addRow() {
        const tbody = document.getElementById('tableBody');
        const rows = tbody.querySelectorAll('.row-item');
        const nextIndex = rows.length;
        
        const tr = document.createElement('tr');
        tr.className = 'border-b border-slate-100 row-item transition-all hover:bg-slate-50';
        tr.innerHTML = `
            <td class="py-3 text-center text-slate-500 row-number font-medium">${nextIndex + 1}</td>
            <td class="py-3 pr-4">
                <input type="text" name="employees[${nextIndex}][name]" placeholder="Karyawan ${nextIndex + 1}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            </td>
            <td class="py-3 pr-4"><input type="number" name="employees[${nextIndex}][hadir]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
            <td class="py-3 pr-4"><input type="number" name="employees[${nextIndex}][izin]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
            <td class="py-3 pr-4"><input type="number" name="employees[${nextIndex}][sakit]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
            <td class="py-3 pr-4"><input type="number" name="employees[${nextIndex}][alfa]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
            <td class="py-3 pr-4"><input type="number" name="employees[${nextIndex}][telat]" placeholder="0" min="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"></td>
            <td class="py-3 text-center">
                <button type="button" onclick="removeRow(this)" class="text-rose-500 hover:text-rose-700 transition p-2 bg-rose-50 hover:bg-rose-100 rounded-lg"><i class="fas fa-trash-alt"></i></button>
            </td>
        `;
        tbody.appendChild(tr);
        updateRowNumbers();
    }

    // Fungsi Hapus Baris
    function removeRow(btn) {
        const tbody = document.getElementById('tableBody');
        // Pastikan minimal tersisa 1 baris
        if (tbody.querySelectorAll('.row-item').length <= 1) {
            alert('Peringatan: Minimal harus ada 1 data karyawan!');
            return;
        }
        btn.closest('tr').remove();
        updateRowNumbers(); // Re-index nomor urut dan nama array
    }
</script>
</body>
</html>
