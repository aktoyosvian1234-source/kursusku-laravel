<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // 1. STATISTIK UTAMA (DATA KESELURUHAN)
        // ==========================================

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

        // ==========================================
        // 2. STATISTIK STATUS KURSUS
        // ==========================================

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

        // ==========================================
        // 3. GRAFIK LAMA: PENDAFTARAN 6 BULAN
        // TETAP DIPERTAHANKAN
        // ==========================================

        $startDate = Carbon::now()
            ->startOfMonth()
            ->subMonths(5);

        $monthlyData = DB::table('enrollments')
            ->selectRaw(
                "DATE_FORMAT(enrolled_at, '%Y-%m') as month, COUNT(*) as total"
            )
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

        // ==========================================
        // 4. FILTER PERIODE ANALITIK
        // ==========================================

        $periodOptions = [
            '7d' => '7 Hari Terakhir',
            '30d' => '30 Hari Terakhir',
            '6m' => '6 Bulan Terakhir',
            '12m' => '12 Bulan Terakhir',
        ];

        $period = $request->query('period', '6m');

        if (!array_key_exists($period, $periodOptions)) {
            $period = '6m';
        }

        $endDate = Carbon::now()->startOfDay();

        if ($period === '7d') {
            $startDate = $endDate->copy()->subDays(6);
            $granularity = 'day';
        } elseif ($period === '30d') {
            $startDate = $endDate->copy()->subDays(29);
            $granularity = 'day';
        } elseif ($period === '12m') {
            $startDate = $endDate->copy()
                ->startOfMonth()
                ->subMonths(11);
            $granularity = 'month';
        } else {
            $startDate = $endDate->copy()
                ->startOfMonth()
                ->subMonths(5);
            $granularity = 'month';
        }

        // ==========================================
        // 5. DATA TREN PENDAFTARAN
        // ==========================================

        $dateFormat = $granularity === 'day'
            ? '%Y-%m-%d'
            : '%Y-%m';

        $trendData = DB::table('enrollments')
            ->selectRaw(
                "DATE_FORMAT(enrolled_at, '{$dateFormat}') as period_key,
                COUNT(*) as total"
            )
            ->whereBetween('enrolled_at', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->groupBy('period_key')
            ->pluck('total', 'period_key');

        $analyticsTrend = collect();

        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $key = $granularity === 'day'
                ? $currentDate->format('Y-m-d')
                : $currentDate->format('Y-m');

            $label = $granularity === 'day'
                ? $currentDate->format('d M')
                : $currentDate->format('M Y');

            $analyticsTrend->push([
                'label' => $label,
                'total' => (int) ($trendData[$key] ?? 0),
            ]);

            if ($granularity === 'day') {
                $currentDate->addDay();
            } else {
                $currentDate->addMonth();
            }
        }

        // ==========================================
        // 6. DISTRIBUSI STATUS PENDAFTARAN
        // ==========================================

        $statusCounts = DB::table('enrollments')
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->whereBetween('enrolled_at', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusDistribution = collect([
            'pending' => 'Menunggu',
            'confirmed' => 'Terkonfirmasi',
            'cancelled' => 'Dibatalkan',
        ])->map(function ($label, $status) use ($statusCounts) {
            return [
                'status' => $status,
                'label' => $label,
                'total' => (int) ($statusCounts[$status] ?? 0),
            ];
        })->values();

        // ==========================================
        // 7. RINGKASAN ANALITIK
        // ==========================================

        $periodTotal = $statusDistribution->sum('total');

        $periodConfirmed = (int) (
            $statusCounts['confirmed'] ?? 0
        );

        $analyticsSummary = [
            'total' => $periodTotal,
            'confirmed' => $periodConfirmed,
            'confirmation_rate' => $periodTotal > 0
                ? round(($periodConfirmed / $periodTotal) * 100, 1)
                : 0,
        ];

        // ==========================================
        // 8. PERFORMA KURSUS
        // ==========================================

        $topCourses = DB::table('enrollments')
            ->join(
                'courses',
                'enrollments.course_id',
                '=',
                'courses.id'
            )
            ->select(
                'courses.id',
                'courses.code',
                'courses.name'
            )
            ->selectRaw('COUNT(enrollments.id) as total')
            ->whereBetween('enrollments.enrolled_at', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->groupBy(
                'courses.id',
                'courses.code',
                'courses.name'
            )
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ==========================================
        // 9. LIMA PENDAFTARAN TERBARU
        // TETAP DIPERTAHANKAN
        // ==========================================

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

        // ==========================================
        // 10. KIRIM DATA KE VIEW
        // ==========================================

        return view('admin.dashboard', compact(
            'stats',
            'courseStats',
            'monthlyRegistrations',
            'latestEnrollments',
            'periodOptions',
            'period',
            'analyticsTrend',
            'statusDistribution',
            'analyticsSummary',
            'topCourses'
        ));
    }
}
