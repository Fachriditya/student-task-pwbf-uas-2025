<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class TemuDokter extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'temu_dokter';

    protected $primaryKey = 'idreservasi_dokter';
    
    protected $fillable = [
        'no_urut',
        'waktu_daftar',
        'status', 
        'idpet',
        'idrole_user', 
        'deleted_by',
    ];

    public $timestamps = false; 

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

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'idpet', 'idpet')->withTrashed();
    }

    public function dokter()
    {
        return $this->belongsTo(RoleUser::class, 'idrole_user', 'idrole_user')->withTrashed();
    }

    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class, 'idreservasi_dokter', 'idreservasi_dokter')->withTrashed();
    }
}