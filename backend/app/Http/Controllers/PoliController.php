<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PoliController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Daftar poli berhasil diambil.',
            'data' => Poli::query()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $poli = Poli::create([
            ...$validated,
            'code' => $this->generateCode(),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Poli berhasil dibuat.',
            'data' => $poli,
        ], 201);
    }

    public function update(Request $request, Poli $poli)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
            'code' => ['sometimes', 'string', 'max:10', Rule::unique('polis', 'code')->ignore($poli->id)],
        ]);

        $poli->update($validated);

        return response()->json([
            'message' => 'Poli berhasil diperbarui.',
            'data' => $poli->fresh(),
        ]);
    }

    public function destroy(Poli $poli)
    {
        $poli->delete();

        return response()->json([
            'message' => 'Poli berhasil dihapus.',
        ]);
    }

    public function todaySchedule()
    {
        $today = now()->dayOfWeek;

        $polis = Poli::query()->where('is_active', true)->orderBy('name')->get();

        $schedules = DoctorSchedule::query()
            ->with(['poli:id,name', 'doctor:id,name'])
            ->where('is_active', true)
            ->where('day_of_week', $today)
            ->orderBy('poli_id')
            ->get();

        $result = $polis->map(function ($poli) use ($schedules) {
            $poliSchedules = $schedules->where('poli_id', $poli->id);
            return [
                'id' => $poli->id,
                'name' => $poli->name,
                'doctor' => $poliSchedules->pluck('doctor.name')->filter()->implode(', ') ?: '-',
                'jam' => $poliSchedules->map(fn ($s) => substr($s->start_time, 0, 5).'-'.substr($s->end_time, 0, 5))->implode(', ') ?: '-',
                'status' => $poli->is_active && $poliSchedules->isNotEmpty() ? 'Buka' : 'Tutup',
            ];
        })->values();

        return response()->json([
            'message' => 'Jadwal poli hari ini.',
            'data' => $result,
        ]);
    }

    private function generateCode(): string
    {
        $lastNumber = Poli::query()
            ->select(DB::raw("MAX(CAST(SUBSTRING(code, 5) AS UNSIGNED)) as max_code_number"))
            ->value('max_code_number');

        $next = ((int) $lastNumber) + 1;

        return 'POL-'.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
