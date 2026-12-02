<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /**
     * Menampilkan seluruh peserta.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $participants = Participant::query()
            ->withCount('enrollments')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Participant::count(),
            'with_enrollments' => Participant::has('enrollments')->count(),
            'without_enrollments' => Participant::doesntHave('enrollments')->count(),
        ];

        return view('admin.participants.index', compact(
            'participants',
            'stats',
            'search'
        ));
    }

    /**
     * Menampilkan detail peserta dan riwayat kursus.
     */
    public function show(Participant $participant)
    {
        $participant->load([
            'user',
            'enrollments.course',
        ]);

        $stats = [
            'total' => $participant->enrollments->count(),
            'pending' => $participant->enrollments
                ->where('status', 'pending')->count(),
            'confirmed' => $participant->enrollments
                ->where('status', 'confirmed')->count(),
            'rejected' => $participant->enrollments
                ->where('status', 'rejected')->count(),
        ];

        return view('admin.participants.show', compact(
            'participant',
            'stats'
        ));
    }
}
