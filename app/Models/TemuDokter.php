<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemuDokter extends Model
{
    protected $table = 'temu_dokter';
    protected $primaryKey = 'idreservasi_dokter';
    
    // Sesuaikan dengan kolom di database
    protected $fillable = [
        'no_urut',
        'waktu_daftar',
        'status', // Contoh: 'Menunggu', 'Diperiksa', 'Selesai'
        'idpet',
        'idrole_user', // ID Dokter yang dituju
    ];

    public $timestamps = false; // Di SQL dump kamu pakai TIMESTAMP DEFAULT CURRENT_TIMESTAMP, bukan created_at Laravel

    // --- RELASI ---

    // Relasi ke Pet (Hewan Pasien)
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'idpet', 'idpet');
    }

    // Relasi ke Dokter (RoleUser)
    public function dokter()
    {
        return $this->belongsTo(RoleUser::class, 'idrole_user', 'idrole_user');
    }
}