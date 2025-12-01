<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    // 1. Kenalkan nama tabelnya
    protected $table = 'rekam_medis';
    
    // 2. Kenalkan Primary Key-nya
    protected $primaryKey = 'idrekam_medis';
    
    // 3. Kolom mana saja yang boleh diisi (Mass Assignable)
    protected $fillable = [
        'idreservasi_dokter',
        'anamnesa',
        'temuan_klinis',
        'diagnosa',
        'dokter_pemeriksa', // Menyimpan ID dari tabel role_user
    ];

    // 4. Pengaturan Timestamp (PENTING!)
    // Karena di database cuma ada 'created_at' dan tidak ada 'updated_at'
    public $timestamps = true; 
    const UPDATED_AT = null; // Kita matikan updated_at agar tidak error

    // --- RELASI (Hubungan Antar Tabel) ---

    // Relasi ke Reservasi (Temu Dokter)
    // Satu Rekam Medis milik Satu Reservasi
    public function reservasi()
    {
        // Pastikan Model TemuDokter sudah ada, atau akan kita buat nanti
        return $this->belongsTo(TemuDokter::class, 'idreservasi_dokter', 'idreservasi_dokter');
    }

    // Relasi ke Dokter (RoleUser)
    public function dokter()
    {
        return $this->belongsTo(RoleUser::class, 'dokter_pemeriksa', 'idrole_user');
    }

    // Relasi ke Detail (Tindakan/Terapi)
    // Satu Rekam Medis bisa punya BANYAK Detail Tindakan
    public function details()
    {
        return $this->hasMany(DetailRekamMedis::class, 'idrekam_medis', 'idrekam_medis');
    }
}