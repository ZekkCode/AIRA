<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Antrean {{ $periodLabel }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        p.meta { color: #555; margin-top: 0; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; font-weight: bold; }
        tr:nth-child(even) td { background: #fafafa; }
    </style>
</head>
<body>
    <h1>Laporan Rekap Antrean Bulanan</h1>
    <p class="meta">Periode: {{ $periodLabel }} &bull; Dicetak: {{ $generatedAt }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Poli</th>
                <th>Dokter</th>
                <th>Pasien</th>
                <th>NIK</th>
                <th>No Antrean</th>
                <th>Status</th>
                <th>Channel</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ optional($row->appointment_date)->format('Y-m-d') }}</td>
                    <td>{{ $row->doctorSchedule?->poli?->name }}</td>
                    <td>{{ $row->doctorSchedule?->doctor?->name }}</td>
                    <td>{{ $row->patient?->name }}</td>
                    <td>{{ $row->patient?->nik }}</td>
                    <td>{{ $row->queue_estimate ? (($row->patient_type ?? 'umum') === 'bpjs' ? 'B' : 'A').'-'.str_pad((string) $row->queue_estimate, 3, '0', STR_PAD_LEFT) : '-' }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->registration_channel }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
