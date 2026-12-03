<?php

namespace App\Policies;

use App\Models\Internship;
use App\Models\User;

class InternshipPolicy
{
    /**
     * Semua user yang sudah login boleh melihat daftar lowongan.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Mahasiswa hanya boleh melihat lowongan berstatus open;
     * admin boleh melihat semua; perusahaan boleh melihat miliknya sendiri.
     */
    public function view(User $user, Internship $internship): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'perusahaan') {
            return $internship->company?->user_id === $user->id;
        }

        return $internship->status === 'open';
    }

    /**
     * Hanya admin dan perusahaan yang boleh membuat lowongan baru.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'perusahaan'], true);
    }

    /**
     * Admin boleh mengubah semua lowongan; perusahaan hanya milik perusahaannya sendiri.
     */
    public function update(User $user, Internship $internship): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'perusahaan' && $internship->company?->user_id === $user->id);
    }

    /**
     * Admin boleh menghapus semua lowongan; perusahaan hanya milik perusahaannya sendiri.
     */
    public function delete(User $user, Internship $internship): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'perusahaan' && $internship->company?->user_id === $user->id);
    }
}
