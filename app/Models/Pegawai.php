<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    public $timestamps = false;
    protected $fillable = ['nama', 'jabatan', 'nomor', 'meja_id'];

    public function meja()
    {
        return $this->belongsTo(Meja::class, 'meja_id');
    }
}
