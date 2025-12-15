<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Pet extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'pet';

    protected $primaryKey = 'idpet';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'idras_hewan',
        'idpemilik',
        'tanggal_lahir',
        'jenis_kelamin',
        'warna_tanda',
        'deleted_by',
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

    public function rasHewan()
    {
        return $this->belongsTo(RasHewan::class, 'idras_hewan')->withTrashed();
    }

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'idpemilik', 'idpemilik')->withTrashed();
    }

    public function jenisHewan()
    {
        return $this->hasOneThrough(
            JenisHewan::class,
            RasHewan::class,
            'idras_hewan',
            'idjenis_hewan',
            'idras_hewan',
            'idjenis_hewan'
        )->withTrashed();
    }
}