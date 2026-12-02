<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            // Mengarahkan pengguna berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('profile');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('email');
    }

    // Menampilkan halaman profil dan riwayat kursus
    public function profile()
    {
        $user = Auth::user();

        $participant = $user->participant;

        $enrollments = $participant
            ? Enrollment::with('course')
                ->where('participant_id', $participant->id)
                ->latest()
                ->get()
            : collect();

        $stats = [
            'total' => $enrollments->count(),
            'pending' => $enrollments->where('status', 'pending')->count(),
            'confirmed' => $enrollments->where('status', 'confirmed')->count(),
            'rejected' => $enrollments->where('status', 'rejected')->count(),
        ];

        return view('profile', compact(
            'user',
            'participant',
            'enrollments',
            'stats'
        ));
    }

    // Menampilkan formulir edit profil
    public function editProfile()
    {
        if (Auth::user()->role !== 'user') {
            abort(403, 'Administrator tidak dapat mengubah profil peserta.');
        }

        $user = Auth::user();
        $participant = $user->participant;

        return view('profile-edit', compact(
            'user',
            'participant'
        ));
    }

    // Memproses perubahan profil
    public function updateProfile(Request $request)
    {
        if (Auth::user()->role !== 'user') {
            abort(403, 'Administrator tidak dapat mengubah profil peserta.');
        }

        $user = Auth::user();
        $participant = $user->participant;

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
                Rule::unique('participants', 'email')
                    ->ignore($participant?->id),
            ],

            'phone' => ['required', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'phone.required' => 'Nomor HP wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $user) {

            $currentUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentUser->name = $validated['name'];
            $currentUser->email = $validated['email'];
            $currentUser->save();

            $participant = Participant::where(
                'user_id',
                $currentUser->id
            )
                ->lockForUpdate()
                ->first();

            if (!$participant) {
                $participant = new Participant();
                $participant->user_id = $currentUser->id;
            }

            $participant->name = $validated['name'];
            $participant->email = $validated['email'];
            $participant->phone = $validated['phone'];
            $participant->save();
        });

        Auth::user()->refresh();

        return redirect()
            ->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Menampilkan halaman Ganti Password
    public function changePassword()
    {
        if (Auth::user()->role !== 'user') {
            abort(403, 'Administrator tidak dapat mengubah password peserta.');
        }

        return view('profile-change-password');
    }

    // Memproses perubahan password
    public function updatePassword(Request $request)
    {
        if (Auth::user()->role !== 'user') {
            abort(403, 'Administrator tidak dapat mengubah password peserta.');
        }

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama yang Anda masukkan salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Password berhasil diperbarui.');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
