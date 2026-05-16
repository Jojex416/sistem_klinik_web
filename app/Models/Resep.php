<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $fillable = [
        'pasien_id', 'dokter_id', 'tanggal',
        'diagnosa', 'catatan', 'status'
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function obats()
    {
        return $this->hasMany(ResepObat::class);
    }
}