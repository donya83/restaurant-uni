<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $guarded = [];

    // public function role()
    // {
    //     return $this->belongsTo(AdminRole::class, 'role_id');
    // }

    public function roles()
    {
        return $this->belongsToMany(AdminRole::class, 'admin_role_user', 'admin_id', 'role_id');
    }


    // public function hasPermission($permission)
    // {
    //     return $this->role && $this->role->permissions->pluck('name')->contains($permission);
    // }

    public function hasPermission($permission)
    {
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('name', $permission)) {
                return true;
            }
        }
        return false;
    }

    public function has_Permission($permission)
    {
        return $this->permissions()->contains($permission);
    }
}
