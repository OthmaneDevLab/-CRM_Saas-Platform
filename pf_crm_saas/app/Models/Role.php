<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    protected $fillable = ['company_id', 'name'];


    public function users()
{
    return $this->belongsToMany(User::class, 'user_role');
}

////////////////////permissions
public function permissions()
{
    return $this->belongsToMany(Permission::class, 'role_permission');
}

public function hasPermission(string $perm): bool
{
    return $this->permissions()->where('name', $perm)->exists();
}
}

