<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class HuluPanen extends Model
{
    protected $table = 'hulu_panen';
    protected $primaryKey = 'id_panen';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_panen', 'id_user', 'varietas', 'berat_gabah_mentah', 
        'tanggal_panen', 'biaya_pupuk_rahasia', 'lokasi_lahan', 'hash_offchain'
    ];

    // Mutator and Accessor for Encryption (MBRRSM Co-use & Non-ownership Rule)
    public function setBiayaPupukRahasiaAttribute($value)
    {
        $this->attributes['biaya_pupuk_rahasia'] = Crypt::encryptString($value);
    }

    public function getBiayaPupukRahasiaAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return null;
        }
    }

    // Hash calculation (BR-07)
    public function calculateHash()
    {
        $dataStr = $this->id_panen . $this->id_user . $this->varietas . $this->tanggal_panen . $this->attributes['biaya_pupuk_rahasia'];
        $this->hash_offchain = hash('sha256', $dataStr);
        return $this->hash_offchain;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function produksiMilling()
    {
        return $this->hasOne(ProduksiMilling::class, 'id_panen', 'id_panen');
    }
}
