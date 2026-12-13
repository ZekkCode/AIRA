<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $limit = min((int) ($request->query('limit', 20)), 100);

        $logs = ActivityLog::query()
            ->with('user:id,name,role')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn ($log) => [
                'id' => $log->id,
                'action' => $log->action,
                'description' => $log->description,
                'time' => $log->created_at->diffForHumans(),
                'user' => $log->user ? [
                    'name' => $log->user->name,
                    'role' => $log->user->role,
                ] : null,
                'created_at' => $log->created_at->toIso8601String(),
            ]);

        return response()->json([
            'message' => 'Log aktivitas berhasil diambil.',
            'data' => $logs,
        ]);
    }
}
