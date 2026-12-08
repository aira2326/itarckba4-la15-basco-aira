<?php

namespace App\Policies;

use App\Models\Movie;
use App\Models\User;

class MoviePolicy
{
    // ✅ viewAny — dapat true
    public function viewAny(User $user): bool
    {
        return true;
    }

    // ✅ view — dapat true
    public function view(User $user, Movie $movie): bool
    {
        return true;
    }

    
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    
    public function update(User $user, Movie $movie): bool
    {
        return $user->role === 'admin';
    }

    
    public function delete(User $user, Movie $movie): bool
    {
        return $user->role === 'admin';
    }

    
    public function restore(User $user, Movie $movie): bool
    {
        //
    }

    public function forceDelete(User $user, Movie $movie): bool
    {
        //
    }
}
