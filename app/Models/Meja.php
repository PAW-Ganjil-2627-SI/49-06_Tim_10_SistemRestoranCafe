<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    protected $table = 'meja';

    public $timestamps = false;

    protected $fillable = [
        'nomor_meja',
        'kapasitas',
        'zona',
        'status',
        'pegawai_id',
    ];
    public function pegawai() {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}