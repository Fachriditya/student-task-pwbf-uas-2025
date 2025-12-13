<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Dokter extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'dokter';
    
    protected $primaryKey = 'id_dokter';

    public $timestamps = false;
    
    protected $fillable = [
        'alamat',
        'no_hp',
        'bidang_dokter',
        'jenis_kelamin',
        'id_user',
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


    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'iduser')->withTrashed();
    }
}