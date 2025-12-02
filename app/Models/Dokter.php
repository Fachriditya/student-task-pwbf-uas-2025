<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    // Nama tabel di database
    protected $table = 'dokter';
    
    // Primary Key
    protected $primaryKey = 'id_dokter';
    
    // Kolom yang boleh diisi
    protected $fillable = [
        'alamat',
        'no_hp',
        'bidang_dokter', // Spesialis
        'jenis_kelamin',
        'id_user'        // Foreign Key ke tabel user
    ];

    // Relasi ke User (Setiap data profil dokter milik satu user)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'iduser');
    }
}