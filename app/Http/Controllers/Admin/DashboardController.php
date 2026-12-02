<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total_courses' => DB::table('courses')->count(),

            'total_participants' => DB::table('participants')->count(),

            'total_enrollments' => DB::table('enrollments')->count(),

            'pending_enrollments' => DB::table('enrollments')
                ->where('status', 'pending')
                ->count(),

            'confirmed_enrollments' => DB::table('enrollments')
                ->where('status', 'confirmed')
                ->count(),

            'total_admins' => DB::table('users')
                ->where('role', 'admin')
                ->count(),
        ];

        // Statistik status kursus
        $courseStats = [
            'open' => DB::table('courses')
                ->where('status', 'open')
                ->count(),

            'draft' => DB::table('courses')
                ->where('status', 'draft')
                ->count(),

            'closed' => DB::table('courses')
                ->where('status', 'closed')
                ->count(),
        ];

        // Pendaftaran enam bulan terakhir
        $startDate = Carbon::now()
            ->startOfMonth()
            ->subMonths(5);

        $monthlyData = DB::table('enrollments')
            ->selectRaw("DATE_FORMAT(enrolled_at, '%Y-%m') as month, COUNT(*) as total")
            ->whereDate('enrolled_at', '>=', $startDate)
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyRegistrations = collect(range(5, 0))
            ->map(function ($monthsAgo) use ($monthlyData) {
                $date = Carbon::now()
                    ->startOfMonth()
                    ->subMonths($monthsAgo);

                $key = $date->format('Y-m');

                return [
                    'month' => $date->format('M Y'),
                    'total' => (int) ($monthlyData[$key] ?? 0),
                ];
            });

        // Lima pendaftaran terbaru
        $latestEnrollments = DB::table('enrollments')
            ->join(
                'participants',
                'enrollments.participant_id',
                '=',
                'participants.id'
            )
            ->join(
                'courses',
                'enrollments.course_id',
                '=',
                'courses.id'
            )
            ->select(
                'enrollments.id',
                'participants.name as participant',
                'participants.email',
                'courses.name as course',
                'enrollments.status',
                'enrollments.enrolled_at'
            )
            ->orderByDesc('enrollments.enrolled_at')
            ->orderByDesc('enrollments.id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'courseStats',
            'monthlyRegistrations',
            'latestEnrollments'
        ));
    }
}
