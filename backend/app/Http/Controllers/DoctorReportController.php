<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\PatientScheduleSelection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DoctorReportController extends Controller
{
    private function getScheduleIds(Request $request)
    {
        return DoctorSchedule::query()
            ->where('doctor_id', $request->user()->id)
            ->pluck('id');
    }

    public function stats(Request $request)
    {
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $from = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to_date'] ?? now()->endOfMonth()->toDateString();

        $scheduleIds = $this->getScheduleIds($request);

        if ($scheduleIds->isEmpty()) {
            return response()->json([
                'message' => 'Data statistik dokter berhasil diambil.',
                'data' => [
                    'period' => ['from' => $from, 'to' => $to],
                    'total_visits' => 0,
                    'avg_wait_time' => 0,
                    'daily_trend' => [],
                    'distribution' => ['bpjs' => 0, 'umum' => 0],
                ],
            ]);
        }

        $baseQuery = PatientScheduleSelection::query()
            ->whereIn('doctor_schedule_id', $scheduleIds)
            ->whereBetween('appointment_date', [$from, $to]);

        $totalVisits = (clone $baseQuery)->whereNotIn('status', ['cancelled', 'skipped'])->count();

        $avgWaitTime = (clone $baseQuery)
            ->whereNotNull('called_at')
            ->whereNotNull('started_at')
            ->get()
            ->avg(fn ($r) => Carbon::parse($r->started_at)->diffInMinutes(Carbon::parse($r->called_at)));

        $dailyTrend = (clone $baseQuery)
            ->selectRaw('appointment_date, COUNT(*) as total')
            ->groupBy('appointment_date')
            ->orderBy('appointment_date')
            ->get()
            ->map(fn ($d) => ['appointment_date' => Carbon::parse($d->appointment_date)->toDateString(), 'total' => (int) $d->total])
            ->values();

        $bpjs = (clone $baseQuery)->where('patient_type', 'bpjs')->whereNotIn('status', ['cancelled', 'skipped'])->count();
        $umum = (clone $baseQuery)->where('patient_type', 'umum')->whereNotIn('status', ['cancelled', 'skipped'])->count();

        return response()->json([
            'message' => 'Data statistik dokter berhasil diambil.',
            'data' => [
                'period' => ['from' => $from, 'to' => $to],
                'total_visits' => $totalVisits,
                'avg_wait_time' => round($avgWaitTime ?: 0),
                'daily_trend' => $dailyTrend,
                'distribution' => ['bpjs' => $bpjs, 'umum' => $umum],
            ],
        ]);
    }

    public function exportMonthly(Request $request)
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'format' => ['nullable', 'string', 'in:xlsx,excel'],
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);
        $format = $validated['format'] ?? 'xlsx';
        $from = now()->setDate($year, $month, 1)->startOfDay();
        $to = (clone $from)->endOfMonth();
        $periodLabel = $from->translatedFormat('F Y');
        $baseFilename = 'laporan-dokter-'.$year.'-'.str_pad((string) $month, 2, '0', STR_PAD_LEFT);

        $scheduleIds = $this->getScheduleIds($request);

        if ($scheduleIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada data jadwal dokter.'], 404);
        }

        $rows = PatientScheduleSelection::query()
            ->with(['patient:id,name,nik', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name'])
            ->whereIn('doctor_schedule_id', $scheduleIds)
            ->whereBetween('appointment_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('appointment_date')
            ->orderBy('queue_estimate')
            ->get();

        if ($format === 'excel') {
            $format = 'xlsx';
        }

        return match ($format) {
            'xlsx' => $this->exportExcel($rows, $periodLabel, $baseFilename),
            default => response()->json(['message' => 'Format tidak didukung.'], 400),
        };
    }

    private function exportExcel($rows, string $periodLabel, string $baseFilename)
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Dokter');

        $sheet->setCellValue('A1', 'Laporan Pelayanan Dokter - '.$periodLabel);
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
