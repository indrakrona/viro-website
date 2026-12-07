<?php

namespace App\Policies;

class UserPolicy extends BasePolicy
{
    protected bool $adminOnly = true;
}
