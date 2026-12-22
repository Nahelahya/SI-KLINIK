<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory;

    public const ADMIN = 'Admin';

    public const PETUGAS = 'Petugas';

    public const DOKTER = 'Dokter';

    public const PIMPINAN = 'Pimpinan';

    protected $table = 'roles';

    protected $primaryKey = 'role_id';

    protected $fillable = ['role_name'];

    /** @return HasMany<User> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}
