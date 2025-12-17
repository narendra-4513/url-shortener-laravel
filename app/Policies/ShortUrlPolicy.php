<?php

namespace App\Policies;

use App\Models\ShortUrl;
use App\Models\User;

class ShortUrlPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('Sales') || $user->hasRole('Manager');
    }

    public function view(User $user, ShortUrl $shortUrl): bool
    {
        if ($user->hasRole('SuperAdmin')) {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return $user->company_id !== $shortUrl->company_id;
        }

        if ($user->hasRole('Member')) {
            return $user->id !== $shortUrl->created_by_user_id;
        }

        return true;
    }
}
