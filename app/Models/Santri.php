<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'alamat'
    ];

    public function berkas()
    {
        return $this->hasMany(Berkas::class);
    }
}