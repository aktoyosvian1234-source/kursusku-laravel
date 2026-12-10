<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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
     * Menampilkan form tambah peserta.
     */
    public function create()
    {
        return view('admin.participants.create');
    }

    /**
     * Menyimpan peserta baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:participants,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'name.max' => 'Nama peserta maksimal 150 karakter.',
            'email.required' => 'Email peserta wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'phone.max' => 'Nomor HP maksimal 20 karakter.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photo = $validated['photo'] ?? null;
        unset($validated['photo']);

        if ($photo) {
            $validated['photo'] = $photo->store('participants', 'public');
        }

        $participant = Participant::create($validated);

        ActivityLogger::log(
            'CREATE',
            'Petugas menambahkan peserta baru: ' .
                $participant->name . ' (' . $participant->email . ').',
            Participant::class,
            $participant->id
        );

        return redirect()
            ->route('admin.participants.show', $participant->id)
            ->with('success', 'Peserta berhasil ditambahkan.');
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
            'cancelled' => $participant->enrollments
                ->where('status', 'cancelled')->count(),
        ];

        return view('admin.participants.show', compact(
            'participant',
            'stats'
        ));
    }

    /**
     * Menampilkan form edit peserta.
     */
    public function edit(Participant $participant)
    {
        return view('admin.participants.edit', compact('participant'));
    }

    /**
     * Memperbarui data peserta.
     */
    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('participants', 'email')->ignore($participant->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'name.max' => 'Nama peserta maksimal 150 karakter.',
            'email.required' => 'Email peserta wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan peserta lain.',
            'phone.max' => 'Nomor HP maksimal 20 karakter.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $oldName = $participant->name;
        $oldEmail = $participant->email;
        $oldPhoto = $participant->photo;

        $photo = $validated['photo'] ?? null;
        unset($validated['photo']);

        if ($photo) {
            $validated['photo'] = $photo->store('participants', 'public');
        }

        $participant->update($validated);

        if ($photo && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        ActivityLogger::log(
            'UPDATE',
            'Petugas memperbarui data peserta: ' .
                $oldName . ' (' . $oldEmail . ') menjadi ' .
                $participant->name . ' (' . $participant->email . ').',
            Participant::class,
            $participant->id
        );

        return redirect()
            ->route('admin.participants.show', $participant->id)
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Menghapus peserta yang tidak memiliki riwayat enrollment.
     */
    public function destroy(Participant $participant)
    {
        if ($participant->enrollments()->exists()) {
            return redirect()
                ->route('admin.participants.index')
                ->with(
                    'error',
                    'Peserta tidak dapat dihapus karena masih memiliki riwayat pendaftaran kursus. Tangani riwayat enrollment terlebih dahulu.'
                );
        }

        $participantName = $participant->name;
        $participantEmail = $participant->email;
        $participantId = $participant->id;
        $photo = $participant->photo;

        $participant->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        ActivityLogger::log(
            'DELETE',
            'Petugas menghapus data peserta: ' .
                $participantName . ' (' . $participantEmail . ').',
            Participant::class,
            $participantId
        );

        return redirect()
            ->route('admin.participants.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}
