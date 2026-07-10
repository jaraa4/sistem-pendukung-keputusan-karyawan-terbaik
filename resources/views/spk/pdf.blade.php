<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil SPK Karyawan Terbaik</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; color: #4338ca; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        th { background-color: #f8fafc; font-weight: bold; color: #475569; }
        .text-center { text-align: center; }
        .badge-1 { color: #d97706; font-weight: bold; }
        .badge { color: #059669; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Hasil SPK Karyawan Terbaik</h1>
        <p>
            Metode: SAW & TOPSIS<br>
            Periode: {{ $periode ? $periode : 'Semua Periode' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="10%">Peringkat</th>
                <th width="35%">Nama Karyawan</th>
                <th class="text-center" width="15%">Jarak D+</th>
                <th class="text-center" width="15%">Jarak D-</th>
                <th class="text-center" width="25%">Nilai Preferensi (V)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $index => $res)
                @php $isFirst = $index === 0; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong style="{{ $isFirst ? 'color: #d97706;' : '' }}">
                            {{ $res['name'] }}
                        </strong>
                        @if($isFirst)
                            <br><small style="color: #d97706;">Karyawan Terbaik</small>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($res['d_plus'], 4) }}</td>
                    <td class="text-center">{{ number_format($res['d_minus'], 4) }}</td>
                    <td class="text-center">
                        <span class="{{ $isFirst ? 'badge-1' : 'badge' }}">
                            {{ number_format($res['score'], 5) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 40px; text-align: right; padding-right: 20px;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p><strong>HRD / Pimpinan</strong></p>
    </div>

</body>
</html>
