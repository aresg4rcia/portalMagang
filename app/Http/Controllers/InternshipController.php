<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Internship;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InternshipController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan daftar lowongan magang dengan filter pencarian, kategori, dan pagination.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Internship::class);

        $user = Auth::user();

        $internships = Internship::with(['company', 'category'])
            // Mahasiswa hanya melihat lowongan yang masih terbuka
            ->when($user->role === 'mahasiswa', function ($query) {
                $query->where('status', 'open');
            })
            // Perusahaan hanya melihat lowongan milik perusahaannya sendiri
            ->when($user->role === 'perusahaan', function ($query) use ($user) {
                $query->whereHas('company', function ($companyQuery) use ($user) {
                    $companyQuery->where('user_id', $user->id);
                });
            })
            // Pencarian sederhana berdasarkan judul lowongan
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = '%' . mb_strtolower($request->search) . '%';
                $query->whereRaw('LOWER(title) LIKE ?', [$keyword]);
            })
            // Filter berdasarkan kategori
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('internships.index', compact('internships', 'categories'));
    }

    /**
     * Menampilkan form tambah lowongan magang.
     */
    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Internship::class);

        $user = Auth::user();

        // User perusahaan wajib memiliki profil company terlebih dahulu
        if ($user->role === 'perusahaan' && ! $user->company) {
            return redirect()
                ->route('companies.create')
                ->with('error', 'Silakan lengkapi profil perusahaan Anda terlebih dahulu sebelum membuat lowongan.');
        }

        $categories = Category::orderBy('name')->get();
        $companies = $user->role === 'admin'
            ? Company::orderBy('name')->get()
            : collect();

        return view('internships.create', compact('categories', 'companies'));
    }

    /**
     * Menyimpan lowongan magang baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Internship::class);

        $user = Auth::user();

        if ($user->role === 'perusahaan' && ! $user->company) {
            return redirect()
                ->route('companies.create')
                ->with('error', 'Silakan lengkapi profil perusahaan Anda terlebih dahulu sebelum membuat lowongan.');
        }

        $rules = $this->validationRules();

        // Admin boleh memilih perusahaan; role perusahaan diambil otomatis dari profil miliknya
        if ($user->role === 'admin') {
            $rules['company_id'] = ['required', 'exists:companies,id'];
        }

        $validated = $request->validate($rules, $this->validationMessages());

        if ($user->role === 'perusahaan') {
            $validated['company_id'] = $user->company->id;
        }

        Internship::create($validated);

        return redirect()
            ->route('internships.index')
            ->with('success', 'Lowongan magang berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail lowongan magang.
     */
    public function show(Internship $internship): View
    {
        $this->authorize('view', $internship);

        $internship->load(['company', 'category']);

        // Cek apakah mahasiswa yang sedang login sudah pernah melamar lowongan ini
        $existingApplication = Auth::user()->role === 'mahasiswa'
            ? $internship->applications()->where('user_id', Auth::id())->first()
            : null;

        return view('internships.show', compact('internship', 'existingApplication'));
    }

    /**
     * Menampilkan form edit lowongan magang.
     */
    public function edit(Internship $internship): View
    {
        $this->authorize('update', $internship);

        $categories = Category::orderBy('name')->get();
        $companies = Auth::user()->role === 'admin'
            ? Company::orderBy('name')->get()
            : collect();

        return view('internships.edit', compact('internship', 'categories', 'companies'));
    }

    /**
     * Memperbarui data lowongan magang.
     */
    public function update(Request $request, Internship $internship): RedirectResponse
    {
        $this->authorize('update', $internship);

        $user = Auth::user();
        // Saat update, deadline tidak wajib after:today agar lowongan lama tetap bisa diedit/ditutup
        $rules = $this->validationRules(false);

        if ($user->role === 'admin') {
            $rules['company_id'] = ['required', 'exists:companies,id'];
        }

        $validated = $request->validate($rules, $this->validationMessages());

        // Pastikan perusahaan tidak bisa mengubah kepemilikan company_id lewat form
        if ($user->role === 'perusahaan') {
            $validated['company_id'] = $user->company->id;
        }

        $internship->update($validated);

        return redirect()
            ->route('internships.index')
            ->with('success', 'Lowongan magang berhasil diperbarui.');
    }

    /**
     * Menghapus lowongan magang.
     */
    public function destroy(Internship $internship): RedirectResponse
    {
        $this->authorize('delete', $internship);

        $internship->delete();

        return redirect()
            ->route('internships.index')
            ->with('success', 'Lowongan magang berhasil dihapus.');
    }

    /**
     * Aturan validasi bersama untuk store dan update lowongan.
     * Parameter $requireFutureDeadline bernilai true saat membuat lowongan baru (store),
     * dan false saat memperbarui lowongan (update).
     *
     * @return array<string, mixed>
     */
    private function validationRules(bool $requireFutureDeadline = true): array
    {
        $deadlineRules = ['required', 'date'];
        if ($requireFutureDeadline) {
            $deadlineRules[] = 'after:today';
        }

        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
            'deadline' => $deadlineRules,
            'status' => ['required', 'in:open,closed'],
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'company_id.required' => 'Perusahaan wajib dipilih.',
            'company_id.exists' => 'Perusahaan yang dipilih tidak valid.',
            'title.required' => 'Judul lowongan wajib diisi.',
            'title.max' => 'Judul lowongan maksimal 150 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'description.required' => 'Deskripsi lowongan wajib diisi.',
            'description.min' => 'Deskripsi lowongan minimal 20 karakter.',
            'location.required' => 'Lokasi magang wajib diisi.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota peserta harus berupa angka.',
            'quota.min' => 'Kuota peserta minimal 1 orang.',
            'deadline.required' => 'Batas waktu pendaftaran wajib diisi.',
            'deadline.date' => 'Format batas waktu pendaftaran tidak valid.',
            'deadline.after' => 'Batas waktu pendaftaran harus setelah hari ini.',
            'status.required' => 'Status lowongan wajib dipilih.',
            'status.in' => 'Status lowongan harus open atau closed.',
        ];
    }
}
