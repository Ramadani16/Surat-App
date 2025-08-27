<?php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\BiodataPegawai;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => true,
            'status' => session('status'),
        ]);
    }

    /**
     * Proses login user.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        $role = Auth::user()->role;

        if ($role === 'sub_umum') {
            return redirect('/dashboard-sub');
        } elseif ($role === 'pegawai_kpu') {
            // Ambil data pegawai berdasarkan email user
            $pegawai = BiodataPegawai::where('email', Auth::user()->email)->first();
            if ($pegawai) {
                // Simpan ruangan_id ke session
                $request->session()->put('ruangan_id', $pegawai->ruangan_id);
            }
            return redirect('/dashboard-kpu');
        }

        return redirect('/'); // fallback kalau role tidak dikenali
    }

    /**
     * Logout user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}