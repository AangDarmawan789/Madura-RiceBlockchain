<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class ProduksiMilling extends Model
{
    protected $table = 'produksi_milling';
    protected $primaryKey = 'id_milling';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_milling', 'id_panen', 'batch_id', 'berat_beras_bersih', 
        'kadar_air', 'broken_rice_rate', 'biaya_operasional_rahasia', 'hash_offchain'
    ];

    public function setBiayaOperasionalRahasiaAttribute($value)
    {
        $this->attributes['biaya_operasional_rahasia'] = Crypt::encryptString($value);
    }

    public function getBiayaOperasionalRahasiaAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function calculateHash()
    {
        $dataStr = $this->id_milling . $this->batch_id . $this->kadar_air . $this->attributes['biaya_operasional_rahasia'];
        $this->hash_offchain = hash('sha256', $dataStr);
        return $this->hash_offchain;
    }

    public function huluPanen()
    {
        return $this->belongsTo(HuluPanen::class, 'id_panen', 'id_panen');
    }

    public function distribusiHilir()
    {
        return $this->hasMany(DistribusiHilir::class, 'batch_id', 'batch_id');
    }
}
