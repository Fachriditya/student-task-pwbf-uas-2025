<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class RasHewan extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'ras_hewan';

    protected $primaryKey = 'idras_hewan';

    public $timestamps = false;

    protected $fillable = [
        'nama_ras', 
        'idjenis_hewan',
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

    public function jenisHewan()
    {
        return $this->belongsTo(JenisHewan::class, 'idjenis_hewan', 'idjenis_hewan')->withTrashed();
    }
}