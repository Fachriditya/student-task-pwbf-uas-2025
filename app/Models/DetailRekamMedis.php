<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class DetailRekamMedis extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $table = 'detail_rekam_medis';
    
    protected $primaryKey = 'iddetail_rekam_medis';
    
    protected $fillable = [
        'idrekam_medis',
        'idkode_tindakan_terapi',
        'detail',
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

    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class, 'idrekam_medis', 'idrekam_medis')->withTrashed();
    }

    public function tindakan()
    {
        return $this->belongsTo(TindakanTerapi::class, 'idkode_tindakan_terapi', 'idkode_tindakan_terapi')->withTrashed();
    }
}