<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan daftar perusahaan (admin melihat semua, perusahaan hanya melihat miliknya).
     */
    public function index(): View
    {
        $this->authorize('viewAny', Company::class);

        $user = Auth::user();

        $query = Company::with('user')->latest();

        // Role perusahaan hanya melihat profil perusahaannya sendiri
        if ($user->role === 'perusahaan') {
            $query->where('user_id', $user->id);
        }

        $companies = $query->paginate(10);

        return view('companies.index', compact('companies'));
    }

    /**
     * Menampilkan form tambah profil perusahaan.
     */
    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Company::class);

        $user = Auth::user();

        // Role perusahaan hanya boleh punya satu profil; arahkan ke edit jika sudah ada
        if ($user->role === 'perusahaan' && $user->company()->exists()) {
            return redirect()->route('companies.edit', $user->company);
        }

        // Untuk admin, sediakan daftar akun perusahaan yang belum punya profil
        $companyUsers = $user->role === 'admin'
            ? User::where('role', 'perusahaan')->doesntHave('company')->orderBy('name')->get()
            : collect();

        return view('companies.create', compact('companyUsers'));
    }

    /**
     * Menyimpan profil perusahaan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Company::class);

        $user = Auth::user();

        // Cegah role perusahaan membuat lebih dari satu profil
        if ($user->role === 'perusahaan' && $user->company()->exists()) {
            return redirect()->route('companies.edit', $user->company);
        }

        $rules = $this->validationRules();

        if ($user->role === 'admin') {
            $rules['user_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'perusahaan'),
                Rule::unique('companies', 'user_id'),
            ];
        }

        $validated = $request->validate($rules, $this->validationMessages());

        // Jika dibuat oleh role perusahaan, pemilik otomatis adalah user yang login
        if ($user->role === 'perusahaan') {
            $validated['user_id'] = $user->id;
        }

        Company::create($validated);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail profil perusahaan.
     */
    public function show(Company $company): View
    {
        $this->authorize('view', $company);

        $company->load('user');

        return view('companies.show', compact('company'));
    }

    /**
     * Menampilkan form edit profil perusahaan.
     */
    public function edit(Company $company): View
    {
        $this->authorize('update', $company);

        return view('companies.edit', compact('company'));
    }

    /**
     * Memperbarui profil perusahaan.
     */
    public function update(Request $request, Company $company): RedirectResponse
    {
        $this->authorize('update', $company);

        $validated = $request->validate($this->validationRules(), $this->validationMessages());

        $company->update($validated);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Menghapus profil perusahaan.
     */
    public function destroy(Company $company): RedirectResponse
    {
        $this->authorize('delete', $company);

        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    /**
     * Aturan validasi bersama untuk store dan update perusahaan.
     *
     * @return array<string, mixed>
     */
    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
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
            'user_id.required' => 'Akun pemilik perusahaan wajib dipilih.',
            'user_id.unique' => 'Akun tersebut sudah memiliki profil perusahaan.',
            'name.required' => 'Nama perusahaan wajib diisi.',
            'name.max' => 'Nama perusahaan maksimal 150 karakter.',
            'address.required' => 'Alamat perusahaan wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'phone.regex' => 'Format nomor telepon hanya boleh berisi angka dan tanda (+, -, spasi, kurung).',
            'website.url' => 'Format website harus berupa URL yang valid (contoh: https://contoh.com).',
            'description.required' => 'Deskripsi perusahaan wajib diisi.',
            'description.min' => 'Deskripsi perusahaan minimal 20 karakter.',
        ];
    }
}
