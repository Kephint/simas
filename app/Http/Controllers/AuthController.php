<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Record login history
            \App\Models\LoginHistory::create([
                'user_id' => Auth::id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'login_at' => now(),
            ]);

            // Add welcome message
            $user = Auth::user();
            $greeting = $this->getGreeting();
            $request->session()->flash('welcome_message', [
                'title' => "Selamat datang kembali, {$user->name}! 👋",
                'message' => "{$greeting} Senang bertemu dengan Anda lagi. Semoga hari Anda menyenangkan!",
                'time' => now()->format('H:i'),
                'date' => now()->format('d F Y')
            ]);

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    private function getGreeting()
    {
        $hour = now()->hour;
        
        if ($hour >= 5 && $hour < 12) {
            return 'Selamat pagi!';
        } elseif ($hour >= 12 && $hour < 15) {
            return 'Selamat siang!';
        } elseif ($hour >= 15 && $hour < 18) {
            return 'Selamat sore!';
        } else {
            return 'Selamat malam!';
        }
    }

    public function logout(Request $request)
    {
        // Update logout time
        \App\Models\LoginHistory::where('user_id', Auth::id())
            ->whereNull('logout_at')
            ->latest()
            ->first()
            ?->update(['logout_at' => now()]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
