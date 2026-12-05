<?php

namespace App\Policies;

class PostPolicy extends BasePolicy
{
    protected bool $author = true;
}
