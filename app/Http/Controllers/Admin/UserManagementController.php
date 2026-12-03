<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Memastikan hanya admin yang dapat mengakses controller ini.
     */
    private function ensureAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Anda tidak memiliki akses untuk mengelola akun.'
        );
    }

    /**
     * Menampilkan daftar seluruh akun.
     */
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = User::with('participant')->latest();

        // Pencarian berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'operator' => User::where('role', 'operator')->count(),
            'user' => User::where('role', 'user')->count(),
        ];

        return view('admin.users.index', compact(
            'users',
            'stats'
        ));
    }

    /**
     * Menampilkan detail akun.
     */
    public function show(User $user)
    {
        $this->ensureAdmin();

        $user->load('participant.enrollments.course');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Menampilkan formulir edit akun.
     */
    public function edit(User $user)
    {
        $this->ensureAdmin();

        $user->load('participant');

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memproses perubahan akun.
     */
    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();

        $participant = $user->participant;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
                Rule::unique('participants', 'email')
                    ->ignore($participant?->id),
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'operator', 'user']),
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
        ]);

        // Admin tidak boleh mengubah role akunnya sendiri.
        if (
            $user->id === Auth::id() &&
            $validated['role'] !== 'admin'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Anda tidak dapat mengubah role akun sendiri.',
                ]);
        }

        DB::transaction(function () use (
            $user,
            $validated
        ) {
            $currentUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentUser->name = $validated['name'];
            $currentUser->email = $validated['email'];
            $currentUser->role = $validated['role'];
            $currentUser->save();

            // Sinkronkan nama dan email peserta jika data peserta tersedia.
            $participant = Participant::where(
                'user_id',
                $currentUser->id
            )
                ->lockForUpdate()
                ->first();

            if ($participant) {
                $participant->name = $validated['name'];
                $participant->email = $validated['email'];
                $participant->save();
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    /**
     * Menghapus akun.
     */
    public function destroy(User $user)
    {
        $this->ensureAdmin();

        // Mencegah admin menghapus akun yang sedang digunakan.
        if ($user->id === Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun yang sedang digunakan.'
            );
        }

        /*
         * Hanya akun User yang dihapus.
         *
         * Relasi participants.user_id menggunakan nullOnDelete(),
         * sehingga data peserta tetap tersimpan.
         * Riwayat pendaftaran juga tetap dipertahankan.
         */
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
