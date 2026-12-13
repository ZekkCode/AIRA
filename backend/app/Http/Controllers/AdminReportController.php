<?php

namespace App\Http\Controllers;

use App\Models\PatientScheduleSelection;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function globalStats(Request $request)
    {
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $from = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to_date'] ?? now()->endOfMonth()->toDateString();

        $baseQuery = PatientScheduleSelection::query()
            ->whereBetween('appointment_date', [$from, $to]);

        $totalVisits = (clone $baseQuery)->whereNotIn('status', ['cancelled', 'skipped'])->count();

        $avgWaitTime = (clone $baseQuery)
            ->whereNotNull('called_at')
            ->whereNotNull('started_at')
            ->get()
            ->avg(fn ($r) => Carbon::parse($r->started_at)->diffInMinutes(Carbon::parse($r->called_at)));

        $busiestPoli = (clone $baseQuery)
            ->selectRaw('doctor_schedules.poli_id, polis.name as poli_name, COUNT(*) as total')
            ->join('doctor_schedules', 'doctor_schedules.id', '=', 'patient_schedule_selections.doctor_schedule_id')
            ->join('polis', 'polis.id', '=', 'doctor_schedules.poli_id')
            ->groupBy('doctor_schedules.poli_id', 'polis.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $dailyTrend = (clone $baseQuery)
            ->selectRaw('appointment_date, COUNT(*) as total')
            ->groupBy('appointment_date')
            ->orderBy('appointment_date')
            ->get()
            ->map(fn ($d) => ['appointment_date' => Carbon::parse($d->appointment_date)->toDateString(), 'total' => (int) $d->total])
            ->values();

        $activeStaff = User::query()->where('is_active', true)->whereIn('role', ['admin', 'dokter', 'perawat'])->count();

        return response()->json([
            'message' => 'Statistik global berhasil diambil.',
            'data' => [
                'period' => ['from' => $from, 'to' => $to],
                'total_visits' => $totalVisits,
                'avg_wait_time' => round($avgWaitTime ?: 0),
                'busiest_poli' => $busiestPoli,
                'daily_trend' => $dailyTrend,
                'active_staff' => $activeStaff,
            ],
        ]);
    }

    public function exportMonthly(Request $request)
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'format' => ['nullable', 'string', 'in:csv,excel,pdf,json'],
        ]);

        $format = $validated['format'] ?? 'csv';

        if ($validated['from_date'] && $validated['to_date']) {
            $from = Carbon::parse($validated['from_date'])->startOfDay();
            $to = Carbon::parse($validated['to_date'])->endOfDay();
            $periodLabel = $from->translatedFormat('d M Y').' - '.$to->translatedFormat('d M Y');
            $baseFilename = 'laporan-antrean-'.$from->format('Ymd').'-'.$to->format('Ymd');
        } else {
            $month = (int) ($validated['month'] ?? now()->month);
            $year = (int) ($validated['year'] ?? now()->year);
            $from = now()->setDate($year, $month, 1)->startOfDay();
            $to = (clone $from)->endOfMonth();
            $periodLabel = $from->translatedFormat('F Y');
            $baseFilename = 'laporan-antrean-'.$year.'-'.str_pad((string) $month, 2, '0', STR_PAD_LEFT);
        }

        $rows = PatientScheduleSelection::query()
            ->with(['patient:id,name,nik', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name'])
            ->whereBetween('appointment_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('appointment_date')
            ->orderBy('doctor_schedule_id')
            ->orderBy('queue_estimate')
            ->get();

        if ($format === 'json') {
            $grouped = $rows->groupBy(function ($row) {
                return optional($row->appointment_date)->toDateString().'|'.$row->doctorSchedule?->poli?->name;
            })->map(function ($group, $key) {
                [$date, $poli] = explode('|', $key);
                $avgWait = $group->filter(fn ($r) => $r->called_at && $r->started_at)
                    ->avg(fn ($r) => Carbon::parse($r->started_at)->diffInMinutes(Carbon::parse($r->called_at)));
                return [
                    'date' => $date,
                    'poli' => $poli,
                    'total_patients' => $group->count(),
                    'avg_wait' => round($avgWait ?: 0),
                    'status' => $avgWait <= 20 ? 'Optimal' : 'Lambat',
                ];
            })->values();

            return response()->json([
                'message' => 'Data laporan harian berhasil diambil.',
                'data' => $grouped,
            ]);
        }

        return match ($format) {
            'pdf' => $this->exportPdf($rows, $periodLabel, $baseFilename),
            'excel' => $this->exportExcel($rows, $periodLabel, $baseFilename),
            default => $this->exportCsv($rows, $baseFilename),
        };
    }

    private function exportCsv($rows, string $baseFilename): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Poli', 'Dokter', 'Pasien', 'NIK', 'No Antrean', 'Status', 'Channel']);

            foreach ($rows as $row) {
                fputcsv($handle, $this->rowToArray($row));
            }

            fclose($handle);
        }, $baseFilename.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function exportExcel($rows, string $periodLabel, string $baseFilename)
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Antrean');

        $sheet->setCellValue('A1', 'Laporan Antrean Bulanan - '.$periodLabel);
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('A2', 'Dicetak: '.now()->format('d/m/Y H:i'));
        $sheet->mergeCells('A2:H2');

        $headers = ['Tanggal', 'Poli', 'Dokter', 'Pasien', 'NIK', 'No Antrean', 'Status', 'Channel'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col.'4', $header);
            $sheet->getStyle($col.'4')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        $rowNum = 5;
        foreach ($rows as $row) {
            $data = $this->rowToArray($row);
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col.$rowNum, $value);
                $col++;
            }
            $rowNum++;
        }

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$baseFilename.'.xlsx"',
        ]);
    }

    private function exportPdf($rows, string $periodLabel, string $baseFilename)
    {
        $pdf = Pdf::loadView('reports.monthly-queue', [
            'rows' => $rows,
            'periodLabel' => $periodLabel,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($baseFilename.'.pdf');
    }

    private function rowToArray(PatientScheduleSelection $row): array
    {
        $prefix = $row->patient_type === 'bpjs' ? 'B' : 'A';
        $queueNumber = $row->queue_estimate
            ? $prefix.'-'.str_pad((string) $row->queue_estimate, 3, '0', STR_PAD_LEFT)
            : '-';

        return [
            optional($row->appointment_date)->toDateString(),
            $row->doctorSchedule?->poli?->name,
            $row->doctorSchedule?->doctor?->name,
            $row->patient?->name,
            $row->patient?->nik,
            $queueNumber,
            $row->status,
            $row->registration_channel,
        ];
    }
}
