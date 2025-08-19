<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role ?? null, ['Admin', 'Teacher'], true);
    }

    public function view(User $user, Student $student): bool
    {
        if (in_array($user->role ?? null, ['Admin', 'Teacher'], true)) {
            return true;
        }
        if (($user->role ?? null) === 'Student') {
            return $student->user_id === $user->id;
        }
        if (($user->role ?? null) === 'Parent') {
            return $student->parents()->whereKey($user->id)->exists();
        }
        return false;
    }

    public function create(User $user): bool
    {
        return ($user->role ?? null) === 'Admin';
    }

    public function update(User $user, Student $student): bool
    {
        return ($user->role ?? null) === 'Admin';
    }

    public function delete(User $user, Student $student): bool
    {
        return ($user->role ?? null) === 'Admin';
    }
}

