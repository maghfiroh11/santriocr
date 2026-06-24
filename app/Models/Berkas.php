<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $table = 'berkas';

    protected $fillable = [
        'santri_id',
        'nama_file',
        'file_path',
        'ground_truth',
        'ocr_result',
        'cer',
        'accuracy',
        'confidence'
    ];

    protected $casts = [
        'cer'        => 'float',
        'accuracy'   => 'float',
        'confidence' => 'float',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }
}