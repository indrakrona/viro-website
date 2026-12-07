<?php

namespace App\Policies;

use App\Models\User;

/** Role-driven access for every CMS model. super_admin: all · editor: all but users · author: journal + media. */
abstract class BasePolicy
{
    protected bool $author = false;   // authors may manage this model
    protected bool $adminOnly = false;

    protected function ok(User $user): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
        if ($this->adminOnly) {
            return false;
        }
        return $user->hasRole('editor') || ($this->author && $user->hasRole('author'));
    }

    public function viewAny(User $user): bool { return $this->ok($user); }
    public function view(User $user, $m = null): bool { return $this->ok($user); }
    public function create(User $user): bool { return $this->ok($user); }
    public function update(User $user, $m = null): bool { return $this->ok($user); }
    public function delete(User $user, $m = null): bool { return $this->ok($user); }
    public function deleteAny(User $user): bool { return $this->ok($user); }
    public function reorder(User $user): bool { return $this->ok($user); }
    public function replicate(User $user, $m = null): bool { return $this->ok($user); }
    public function restore(User $user, $m = null): bool { return $this->ok($user); }
    public function forceDelete(User $user, $m = null): bool { return $this->ok($user); }
}
