<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class WebAuthController extends Controller
{
    public function showLogin()
    {
        if (session('user')) {
            return session('user')['role'] === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.consultation');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email:rfc|max:255',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email harus diisi.',
            'email.email'       => 'Format email tidak valid. Contoh: nama@gmail.com',
            'password.required' => 'Password harus diisi.',
        ]);

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        session(['user' => [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ]]);

        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.consultation');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|min:2|max:100',
            'email'    => 'required|email:rfc|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required'     => 'Email harus diisi.',
            'email.email'        => 'Format email tidak valid. Contoh: nama@gmail.com',
            'email.unique'       => 'Email sudah terdaftar. Gunakan email lain atau masuk.',
            'email.max'          => 'Email terlalu panjang.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'name.min'           => 'Nama minimal 2 karakter.',
            'name.required'      => 'Nama harus diisi.',
        ]);

        User::create([
            'name'     => trim($request->name),
            'email'    => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan masuk dengan email Anda.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    public function showForgotForm()
    {
        if (session('user')) {
            return session('user')['role'] === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.consultation');
        }
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc|max:255',
        ], [
            'email.required' => 'Email harus diisi.',
            'email.email'    => 'Format email tidak valid. Contoh: nama@gmail.com',
        ]);

        // Normalisasi email sebelum dikirim ke broker
        $email = strtolower(trim($request->email));
        $request->merge(['email' => $email]);

        // Cek apakah email terdaftar dan siapkan token reset
        $resetUrl = null;
        try {
            $user = User::where('email', $email)->first();
            if ($user) {
                $token = Password::broker()->createToken($user);
                $emailSent = false;

                // Coba kirim email sungguhan jika mailer aktif
                $isRealMailer = config('mail.default') !== 'log' && (env('MAIL_HOST') || env('RESEND_API_KEY'));
                if ($isRealMailer) {
                    try {
                        $user->sendPasswordResetNotification($token);
                        $emailSent = true;
                    } catch (\Throwable $mailEx) {
                        \Log::warning('[ResetPassword] Gagal kirim email: ' . $mailEx->getMessage());
                        $emailSent = false;
                    }
                }

                // Jika email tidak terkirim (driver log / server email belum disetel / gagal kirim),
                // sediakan link reset langsung agar fitur reset password BISA DIGUNAKAN DI MANA SAJA!
                if (! $emailSent) {
                    $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);
                }
            }
        } catch (\Throwable $e) {
            \Log::error('[ResetPassword] Gagal proses reset: ' . $e->getMessage());
        }

        return back()->with('status',
            $resetUrl
                ? 'Tautan reset password berhasil dibuat. Silakan klik tombol di bawah untuk langsung memperbarui kata sandi Anda:'
                : 'Jika email tersebut terdaftar, tautan reset password akan segera dikirimkan ke inbox Anda. Mohon periksa juga folder Spam.'
        )->with('reset_url', $resetUrl);
    }

    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email ?? '',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email:rfc|max:255',
            'password' => 'required|min:8|confirmed',
        ], [
            'token.required'     => 'Token reset tidak valid.',
            'email.required'     => 'Email harus diisi.',
            'email.email'        => 'Format email tidak valid.',
            'password.required'  => 'Password baru harus diisi.',
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Normalisasi email
        $request->merge(['email' => strtolower(trim($request->email))]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Password berhasil diperbarui! Silakan masuk dengan password baru Anda.');
        }

        // Petakan kode error ke pesan Indonesia
        $errorMessages = [
            Password::INVALID_TOKEN => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            Password::INVALID_USER  => 'Email tidak ditemukan dalam sistem kami.',
            Password::RESET_THROTTLED => 'Terlalu banyak percobaan. Mohon tunggu beberapa saat sebelum mencoba lagi.',
        ];

        $errorMessage = $errorMessages[$status]
            ?? 'Gagal mereset password. Silakan coba lagi.';

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $errorMessage]);
    }
}