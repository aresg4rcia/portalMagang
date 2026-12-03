<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Semua role yang login boleh melihat daftar lamaran (difilter di controller sesuai role).
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Admin melihat semua lamaran; mahasiswa hanya miliknya sendiri;
     * perusahaan hanya lamaran untuk lowongan milik perusahaannya.
     */
    public function view(User $user, Application $application): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'mahasiswa') {
            return $application->user_id === $user->id;
        }

        if ($user->role === 'perusahaan') {
            return $application->internship?->company?->user_id === $user->id;
        }

        return false;
    }

    /**
     * Hanya mahasiswa yang boleh mengirim lamaran magang.
     */
    public function create(User $user): bool
    {
        return $user->role === 'mahasiswa';
    }

    /**
     * Hanya admin dan perusahaan pemilik lowongan yang boleh mengubah status lamaran.
     */
    public function update(User $user, Application $application): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'perusahaan') {
            return $application->internship?->company?->user_id === $user->id;
        }

        return false;
    }

    /**
     * Admin boleh menghapus lamaran mana saja;
     * mahasiswa hanya boleh membatalkan lamaran miliknya jika statusnya masih 'dikirim'.
     */
    public function delete(User $user, Application $application): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'mahasiswa') {
            return $application->user_id === $user->id
                && $application->status === 'dikirim';
        }

        return false;
    }
}
