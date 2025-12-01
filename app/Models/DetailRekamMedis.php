<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailRekamMedis extends Model
{
    // 1. Nama Tabel
    protected $table = 'detail_rekam_medis';
    
    // 2. Primary Key
    protected $primaryKey = 'iddetail_rekam_medis';
    
    // 3. Kolom yang boleh diisi
    protected $fillable = [
        'idrekam_medis',
        'idkode_tindakan_terapi',
        'detail', // Keterangan tambahan tindakan
    ];
    
    // 4. Matikan timestamp karena tabel ini tidak punya kolom created_at/updated_at
    public $timestamps = false;

    // --- RELASI ---

    // Kebalikan dari hasMany di atas
    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class, 'idrekam_medis', 'idrekam_medis');
    }

    // Relasi ke Master Data Tindakan
    public function tindakan()
    {
        // Pastikan nama Modelnya sesuai dengan file yang kamu punya (misal: KodeTindakanTerapi)
        return $this->belongsTo(TindakanTerapi::class, 'idkode_tindakan_terapi', 'idkode_tindakan_terapi');
    }
}