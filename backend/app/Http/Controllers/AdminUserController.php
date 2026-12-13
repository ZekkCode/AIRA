<?php

namespace App\Http\Controllers;

use App\Models\NurseStaff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'role' => ['nullable', 'string', 'in:admin,dokter,perawat,pasien'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = $validated['search'] ?? null;

        $users = User::query()
            ->when(isset($validated['role']), fn ($q) => $q->where('role', $validated['role']))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'is_active', 'created_at']);

        return response()->json([
            'message' => 'Daftar user berhasil diambil.',
            'data' => $users,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', 'in:admin,dokter,perawat'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::query()->create([
            ...$validated,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        if ($validated['role'] === 'perawat') {
            NurseStaff::query()->create([
                'user_id' => $user->id,
                'nip' => $request->input('nip'),
                'jabatan' => $request->input('jabatan'),
                'unit' => $request->input('unit'),
                'shift' => $request->input('shift'),
            ]);
        }

        return response()->json([
            'message' => 'User berhasil ditambahkan.',
            'data' => $user->only(['id', 'name', 'email', 'role', 'is_active', 'created_at']),
        ], 201);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'string', 'min:8'],
            'role' => ['sometimes', 'string', 'in:admin,dokter,perawat,pasien'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user->update($validated);

        $role = $validated['role'] ?? $user->role;
        if ($role === 'perawat' && ! $user->nurseStaff) {
            NurseStaff::query()->create([
                'user_id' => $user->id,
                'jabatan' => 'Perawat',
            ]);
        }

        return response()->json([
            'message' => 'User berhasil diperbarui.',
            'data' => $user->fresh()->only(['id', 'name', 'email', 'role', 'is_active', 'created_at']),
        ]);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.',
        ]);
    }
}
