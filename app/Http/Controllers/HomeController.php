<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Memastikan hanya user yang sudah login dapat mengakses dashboard.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Menampilkan dashboard sesuai role pengguna.
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Hitung ringkasan statistik untuk admin menggunakan Eloquent count()
            $stats = [
                'users' => User::count(),
                'companies' => Company::count(),
                'internships' => Internship::count(),
                'applications' => Application::count(),
            ];

            // Ambil 5 lamaran terbaru beserta relasi pelamar dan lowongan
            $latestApplications = Application::with(['user', 'internship.company'])
                ->latest()
                ->take(5)
                ->get();

            return view('home', compact('user', 'stats', 'latestApplications'));
        }

        return view('home', compact('user'));
    }
}
