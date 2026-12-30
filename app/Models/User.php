<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /** @return HasMany<StockOpname, $this> */
    public function stockOpnamesAsAdmin(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'admin_id');
    }

    /** @return HasMany<StockOpname, $this> */
    public function stockOpnamesAsSupervisor(): HasMany
    {
        return $this->hasMany(StockOpname::class, 'supervisor_id');
    }

    /** @return HasMany<ActivityLog, $this> */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    /** @return HasMany<StockOpnameDetail, $this> */
    public function petugasDetails(): HasMany
    {
        return $this->hasMany(StockOpnameDetail::class, 'petugas_id');
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Admin',
            'petugas_warehouse' => 'Petugas Warehouse',
            'supervisor' => 'Supervisor',
            default => ucfirst(str_replace('_', ' ', (string) $this->role)),
        };
    }
}
