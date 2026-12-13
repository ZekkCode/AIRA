<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\NurseStaff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NurseStaffController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'shift' => ['nullable', 'string', 'max:20'],
        ]);

        $staff = NurseStaff::with('user:id,name,email,is_active')
            ->when(isset($validated['search']), fn ($q) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$validated['search']}%")))
            ->when(isset($validated['shift']), fn ($q) => $q->where('shift', $validated['shift']))
            ->orderBy('id')
            ->get()
            ->map(fn (NurseStaff $s) => $this->formatStaff($s));

        return response()->json([
            'message' => 'Daftar staf perawat berhasil diambil.',
            'data' => $staff,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:nurse_staffs,nip'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:100'],
            'shift' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'perawat',
            'is_active' => true,
        ]);

        $staff = NurseStaff::create([
            'user_id' => $user->id,
            'nip' => $validated['nip'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'unit' => $validated['unit'] ?? null,
            'shift' => $validated['shift'] ?? null,
        ]);

        $staff->load('user:id,name,email,is_active');

        return response()->json([
            'message' => 'Perawat berhasil ditambahkan.',
            'data' => $this->formatStaff($staff),
        ], 201);
    }

    public function update(Request $request, NurseStaff $nurseStaff)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($nurseStaff->user_id)],
            'password' => ['sometimes', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('nurse_staffs', 'nip')->ignore($nurseStaff->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:100'],
            'shift' => ['nullable', 'string', 'max:20'],
        ]);

        $userData = array_filter([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'password' => $validated['password'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        if (!empty($userData)) {
            $nurseStaff->user->update($userData);
        }

        $staffData = array_filter([
            'nip' => $validated['nip'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'unit' => $validated['unit'] ?? null,
            'shift' => $validated['shift'] ?? null,
        ], fn ($v) => $v !== null);

        if (!empty($staffData)) {
            $nurseStaff->update($staffData);
        }

        $nurseStaff->load('user:id,name,email,is_active');

        return response()->json([
            'message' => 'Perawat berhasil diperbarui.',
            'data' => $this->formatStaff($nurseStaff),
        ]);
    }

    public function destroy(NurseStaff $nurseStaff)
    {
        $nurseStaff->user->delete();

        return response()->json([
            'message' => 'Perawat berhasil dihapus.',
        ]);
    }

    private function formatStaff(NurseStaff $s): array
    {
        $name = $s->user->name;
        $parts = explode(' ', $name);
        $initials = '';
        foreach ($parts as $p) {
            if (!empty($p)) $initials .= strtoupper($p[0]);
        }
        $initials = substr($initials, 0, 2);

        $bgClasses = ['bg-primary/10 text-primary', 'bg-action/10 text-action', 'bg-amber-50 text-amber-600', 'bg-surface text-primary'];
        $bgIdx = crc32((string) $s->id) % count($bgClasses);

        return [
            'id' => $s->id,
            'name' => $name,
            'nip' => $s->nip ?? '-',
            'initials' => $initials,
            'avatarBg' => $bgClasses[$bgIdx],
            'jabatan' => $s->jabatan ?? '-',
            'unit' => $s->unit ?? '-',
            'shift' => $s->shift ?? '-',
            'status' => $s->user->is_active ? 'Aktif' : 'Cuti',
        ];
    }
}
