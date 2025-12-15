<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class RoleUser extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'role_user';

    protected $primaryKey = 'idrole_user';

    public $timestamps = false;

    protected $fillable = [
        'idrole_user',
        'iduser',
        'idrole',
        'status',
        'deleted_by'
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            if (Auth::check()) {
                $model->deleted_by = Auth::id();
                $model->save();
            }
        });
    }
    
    public function role()
    {
        return $this->belongsTo(Role::class, 'idrole', 'idrole')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser')->withTrashed();
    }
}