<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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

            // Mencatat aktivitas login Admin
            if (Auth::user()->role === 'admin') {
                ActivityLogger::log(
                    'login',
                    'Admin berhasil login ke sistem.'
                );
            }

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->role === 'operator') {
                return redirect()->route('operator.dashboard');
            }

            return redirect()->route('profile');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('email');
    }

    // Menampilkan profil akun yang sedang login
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

    // Menampilkan formulir edit profil sendiri
    public function editProfile()
    {
        $user = Auth::user();
        $participant = $user->participant;

        return view('profile-edit', compact(
            'user',
            'participant'
        ));
    }

    // Memproses perubahan profil sendiri
    public function updateProfile(Request $request)
    {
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

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photo = $request->file('photo');
        $newPhotoPath = null;
        $oldPhotoPath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $user,
                $photo,
                &$newPhotoPath,
                &$oldPhotoPath
            ) {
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

                if ($photo) {
                    $oldPhotoPath = $participant->photo;

                    $newPhotoPath = $photo->store(
                        'participants',
                        'public'
                    );

                    if (!$newPhotoPath) {
                        throw new \RuntimeException(
                            'Foto gagal disimpan.'
                        );
                    }

                    $participant->photo = $newPhotoPath;
                }

                $participant->save();
            });
        } catch (\Throwable $exception) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        // Hapus foto lama setelah perubahan berhasil
        if (
            $newPhotoPath &&
            $oldPhotoPath &&
            $oldPhotoPath !== $newPhotoPath
        ) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        Auth::user()->refresh();

        return redirect()
            ->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Menghapus foto profil sendiri
    public function deletePhoto()
    {
        $user = Auth::user();
        $photoPath = null;

        DB::transaction(function () use ($user, &$photoPath) {
            $participant = Participant::where(
                'user_id',
                $user->id
            )
                ->lockForUpdate()
                ->first();

            if (!$participant || !$participant->photo) {
                return;
            }

            $photoPath = $participant->photo;

            $participant->photo = null;
            $participant->save();
        });

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    // Menampilkan halaman ganti password sendiri
    public function changePassword()
    {
        return view('profile-change-password');
    }

    // Memproses perubahan password sendiri
    public function updatePassword(Request $request)
    {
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
        // Mencatat aktivitas logout Admin sebelum sesi dihapus
        if (Auth::check() && Auth::user()->role === 'admin') {
            ActivityLogger::log(
                'logout',
                'Admin berhasil logout dari sistem.'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
