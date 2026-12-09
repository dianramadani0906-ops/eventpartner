<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\OrganizerProfile;
use App\Models\SponsorProfile;
use App\Models\User;
use App\Notifications\EventPartnerNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan oleh administrator.',
            ]);
        }

        ActivityLog::record('auth.login', "{$user->name} ({$user->role}) masuk ke sistem.");

        return redirect()->intended($user->dashboardRoute());
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:organizer,sponsor'],
            'organization_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'role.in' => 'Tipe akun harus Penyelenggara Event atau Sponsor.',
            'organization_name.required' => 'Nama organisasi atau perusahaan wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
                'password' => Hash::make($validated['password']),
            ]);

            if ($validated['role'] === User::ROLE_ORGANIZER) {
                OrganizerProfile::create([
                    'user_id' => $user->id,
                    'organization_name' => $validated['organization_name'],
                    'pic_name' => $validated['name'],
                    'phone' => $validated['phone'] ?? null,
                    'city' => $validated['city'] ?? null,
                ]);
            } else {
                SponsorProfile::create([
                    'user_id' => $user->id,
                    'company_name' => $validated['organization_name'],
                    'pic_name' => $validated['name'],
                    'phone' => $validated['phone'] ?? null,
                    'city' => $validated['city'] ?? null,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $user->notify(new EventPartnerNotification(
            title: 'Selamat Datang di EVENTPARTNER!',
            message: 'Akun Anda berhasil dibuat. Lengkapi profil Anda untuk memulai kolaborasi.',
            url: $user->isOrganizer() ? route('organizer.profile.edit') : route('sponsor.profile.edit'),
            icon: 'solar:confetti-bold-duotone',
            color: 'success'
        ));

        ActivityLog::record('auth.register', "Pengguna baru terdaftar: {$user->name} sebagai {$user->role}.", $user);

        return redirect($user->dashboardRoute())->with('success', 'Registrasi berhasil! Selamat datang di EVENTPARTNER.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::record('auth.logout', "{$user->name} keluar dari sistem.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
