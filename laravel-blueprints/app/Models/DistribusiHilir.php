<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class DistribusiHilir extends Model
{
    protected $table = 'distribusi_hilir';
    protected $primaryKey = 'id_distribusi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_distribusi', 'batch_id', 'no_kendaraan', 'nama_driver', 
        'tanggal_pengiriman', 'kabupaten_tujuan', 'biaya_angkut_rahasia', 'hash_offchain'
    ];

    public function setBiayaAngkutRahasiaAttribute($value)
    {
        $this->attributes['biaya_angkut_rahasia'] = Crypt::encryptString($value);
    }

    public function getBiayaAngkutRahasiaAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function calculateHash()
    {
        $dataStr = $this->id_distribusi . $this->batch_id . $this->no_kendaraan . $this->attributes['biaya_angkut_rahasia'];
        $this->hash_offchain = hash('sha256', $dataStr);
        return $this->hash_offchain;
    }

    public function produksiMilling()
    {
        return $this->belongsTo(ProduksiMilling::class, 'batch_id', 'batch_id');
    }
}
