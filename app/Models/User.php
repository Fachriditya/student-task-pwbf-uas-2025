<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'user'; 

    protected $primaryKey = 'iduser'; 

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'deleted_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            if (Auth::check()) {
            $user->deleted_by = Auth::id();
            $user->save();
            }

            if ($user->pemilik) {
            $user->pemilik()->delete();
            }

            if ($user->dokter) {
            $user->dokter()->delete();
            }

            if ($user->perawat) {
            $user->perawat()->delete();
            }
        });
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'iduser', 'idrole');
    }

    public function dokter()
    {
        return $this->hasOne(Dokter::class, 'id_user', 'iduser')->withTrashed();
    }

    public function perawat()
    {
        return $this->hasOne(Perawat::class, 'id_user', 'iduser')->withTrashed();
    }

    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'iduser', 'iduser')->withTrashed();
    }
}