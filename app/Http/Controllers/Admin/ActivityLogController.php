<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan daftar dan statistik aktivitas Admin/Operator.
     */
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));

        $action = strtoupper($request->query('action', ''));
        $role = strtolower($request->query('role', ''));
        $module = $request->query('module', '');

        $allowedActions = [
            'LOGIN',
            'LOGOUT',
            'CREATE',
            'UPDATE',
            'DELETE',
        ];

        $allowedRoles = [
            'admin',
            'operator',
        ];

        if (!in_array($action, $allowedActions, true)) {
            $action = null;
        }

        if (!in_array($role, $allowedRoles, true)) {
            $role = null;
        }

        $allowedModules = [
            'Course',
            'Participant',
            'Enrollment',
        ];

        if (!in_array($module, $allowedModules, true)) {
            $module = null;
        }

        $query = ActivityLog::with('user');

        // Pencarian nama, email, deskripsi, dan IP Address.
        if ($q !== '') {
            $query->where(function ($search) use ($q) {
                $search->where('description', 'like', "%{$q}%")
                    ->orWhere('ip_address', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($userQuery) use ($q) {
                        $userQuery->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }

        // Filter jenis aktivitas.
        if ($action !== null) {
            $query->whereRaw('UPPER(action) = ?', [$action]);
        }

        // Filter role pengguna.
        if ($role !== null) {
            $query->where('role', $role);
        }

        // Filter modul.
        if ($module !== null) {
            $query->where('subject_type', 'like', "%{$module}%");
        }

        // Data aktivitas dengan pagination.
        $activityLogs = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Statistik seluruh aktivitas.
        $stats = [
            'total' => ActivityLog::count(),

            'login' => ActivityLog::whereRaw(
                'UPPER(action) = ?', ['LOGIN']
            )->count(),

            'create' => ActivityLog::whereRaw(
                'UPPER(action) = ?', ['CREATE']
            )->count(),

            'update' => ActivityLog::whereRaw(
                'UPPER(action) = ?', ['UPDATE']
            )->count(),

            'delete' => ActivityLog::whereRaw(
                'UPPER(action) = ?', ['DELETE']
            )->count(),

            'admin' => ActivityLog::where('role', 'admin')->count(),

            'operator' => ActivityLog::where('role', 'operator')->count(),
        ];

        return view('admin.activity-logs.index', compact(
            'activityLogs',
            'stats',
            'q',
            'action',
            'role',
            'module'
        ));
    }
}
