<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    /**
     * Hanya admin dan perusahaan yang boleh melihat daftar profil perusahaan.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'perusahaan'], true);
    }

    /**
     * Admin boleh melihat semua perusahaan; role perusahaan hanya boleh melihat miliknya sendiri.
     */
    public function view(User $user, Company $company): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'perusahaan' && $company->user_id === $user->id);
    }

    /**
     * Hanya admin dan perusahaan yang boleh membuat profil perusahaan.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'perusahaan'], true);
    }

    /**
     * Admin boleh mengubah semua perusahaan; role perusahaan hanya miliknya sendiri.
     */
    public function update(User $user, Company $company): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'perusahaan' && $company->user_id === $user->id);
    }

    /**
     * Admin boleh menghapus semua perusahaan; role perusahaan hanya miliknya sendiri.
     */
    public function delete(User $user, Company $company): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'perusahaan' && $company->user_id === $user->id);
    }
}
