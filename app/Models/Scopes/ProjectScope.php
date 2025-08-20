<?php

namespace App\Models\Scopes;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Builder;

class ProjectScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (Auth::hasUser() && !Auth::user()->hasRole('Admin')) {
            $builder->whereHas('project.users', fn($q) => $q->where('users.id', Auth::id()));
        }
    }
}
