<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\MahasiswaProfile;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return match (Auth::user()->role) {
                'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
                'dosen' => redirect()->route('dosen.dashboard'),
                default => abort(403),
            };
        }

        return view('auth.login');
    }


    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Login menggunakan email (dosen) atau NIM (mahasiswa)
        if (filter_var($request->login, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->login)->where('role', 'dosen')->first();
        } else {
            $profile = MahasiswaProfile::where('nim', $request->login)->first();
            $user = $profile?->user;
        }

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            return match ($user->role) {
                'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
                'dosen' => redirect()->route('dosen.dashboard'),
                default => abort(403)
            };
        }

        return back()->withErrors([
            'login' => 'Login gagal. Periksa kembali NIM/email dan password.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

