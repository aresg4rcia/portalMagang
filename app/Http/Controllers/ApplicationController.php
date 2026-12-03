<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan daftar lamaran sesuai role (mahasiswa: lamarannya, perusahaan: lamaran masuk, admin: semua).
     */
    public function index(): View
    {
        $this->authorize('viewAny', Application::class);

        $user = Auth::user();

        $applications = Application::with(['internship.company', 'user'])
            ->when($user->role === 'mahasiswa', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($user->role === 'perusahaan', function ($query) use ($user) {
                $query->whereHas('internship.company', function ($companyQuery) use ($user) {
                    $companyQuery->where('user_id', $user->id);
                });
            })
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    /**
     * Menyimpan lamaran baru mahasiswa beserta file CV (PDF) ke disk local (privat).
     */
    public function store(Request $request, Internship $internship): RedirectResponse
    {
        $this->authorize('create', Application::class);

        $user = Auth::user();

        // Tolak jika lowongan sudah ditutup atau melewati batas waktu pendaftaran
        if ($internship->status !== 'open' || $internship->deadline->lt(today())) {
            return back()->with('error', 'Lowongan ini sudah ditutup atau melewati batas pendaftaran.');
        }

        // Cegah mahasiswa melamar dua kali pada lowongan yang sama
        $alreadyApplied = Application::where('internship_id', $internship->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Anda sudah pernah melamar ke lowongan ini.');
        }

        $validated = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'cover_letter' => ['required', 'string', 'min:20'],
        ], [
            'cv.required' => 'File CV wajib diunggah.',
            'cv.mimes' => 'File CV harus berformat PDF.',
            'cv.max' => 'Ukuran file CV maksimal 2 MB (2048 KB).',
            'cover_letter.required' => 'Surat lamaran (cover letter) wajib diisi.',
            'cover_letter.min' => 'Surat lamaran minimal 20 karakter.',
        ]);

        // Simpan file CV di disk 'local' (privat, tidak dapat diakses langsung via URL publik)
        $cvPath = $request->file('cv')->store('cvs', 'local');

        Application::create([
            'internship_id' => $internship->id,
            'user_id' => $user->id,
            'cv_path' => $cvPath,
            'cover_letter' => $validated['cover_letter'],
            'status' => 'dikirim',
        ]);

        return redirect()
            ->route('applications.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }

    /**
     * Menampilkan detail lamaran beserta link unduh CV dan form ubah status.
     */
    public function show(Application $application): View
    {
        $this->authorize('view', $application);

        $application->load(['internship.company', 'user']);

        return view('applications.show', compact('application'));
    }

    /**
     * Mengarahkan ke halaman detail lamaran (form ubah status ada di halaman show).
     */
    public function edit(Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        return redirect()->route('applications.show', $application);
    }

    /**
     * Memperbarui status lamaran (diproses, diterima, ditolak) dengan pengecekan kuota.
     */
    public function update(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        $validated = $request->validate([
            'status' => ['required', 'in:diproses,diterima,ditolak'],
        ], [
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Status lamaran hanya boleh diproses, diterima, atau ditolak.',
        ]);

        // Jika status diubah menjadi diterima, pastikan kuota lowongan belum penuh
        if ($validated['status'] === 'diterima') {
            $acceptedCount = $application->internship->applications()
                ->where('status', 'diterima')
                ->where('id', '!=', $application->id)
                ->count();

            if ($acceptedCount >= $application->internship->quota) {
                return back()->with('error', 'Kuota lowongan sudah penuh, tidak dapat menerima pelamar lagi.');
            }
        }

        $application->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }

    /**
     * Menghapus lamaran sekaligus menghapus file CV dari storage privat.
     */
    public function destroy(Application $application): RedirectResponse
    {
        $this->authorize('delete', $application);

        if ($application->cv_path && Storage::disk('local')->exists($application->cv_path)) {
            Storage::disk('local')->delete($application->cv_path);
        }

        $application->delete();

        return redirect()
            ->route('applications.index')
            ->with('success', 'Lamaran berhasil dihapus.');
    }

    /**
     * Mengunduh file CV dari disk local secara aman setelah lolos otorisasi.
     */
    public function downloadCv(Application $application): StreamedResponse
    {
        $this->authorize('view', $application);

        if (! $application->cv_path || ! Storage::disk('local')->exists($application->cv_path)) {
            abort(404, 'File CV tidak ditemukan.');
        }

        return Storage::disk('local')->download($application->cv_path);
    }
}
