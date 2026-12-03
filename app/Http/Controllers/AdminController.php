<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Memproses login administrator
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.'
                ])
                ->onlyInput('email');
        }

        // Regenerasi session
        $request->session()->regenerate();

        // Simpan data administrator
        $request->session()->put([
            'admin_id' => $user->id,
            'admin_name' => $user->name,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Login berhasil!');
    }

    // Menampilkan dashboard
    public function dashboard()
    {
        $totalProjects = Project::count();
        $totalUsers = User::count();

        return view('admin.dashboard', compact(
            'totalProjects',
            'totalUsers'
        ));
    }

    // Logout administrator
    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_name',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Berhasil logout.');
    }
}
