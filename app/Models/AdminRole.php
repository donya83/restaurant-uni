<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminRole extends Model
{
    use HasFactory;

    protected $guarded = [];

    // public function admins()
    // {
    //     return $this->hasMany(Admin::class, 'role_id');
    // }

        public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_role_user', 'role_id', 'admin_id');
    }

    
    public function permissions()
    {
        return $this->belongsToMany(AdminPermission::class, 'admin_permission_role', 'role_id', 'permission_id');
    }
    

    public function users()
    {
        return $this->belongsToMany(User::class, 'admin_role_user', 'role_id', 'user_id');
    }
}
