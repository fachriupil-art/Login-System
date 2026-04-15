<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_penerima',
        'no_hp',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'provinsi',      // Tambahkan ini jika di Controller kamu simpan $prov->name
        'kota',          // Tambahkan ini jika di Controller kamu simpan $kab->name
        'alamat_lengkap',
        'kode_pos',
        'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function province() { return $this->belongsTo(Province::class, 'province_id'); }
    public function regency()  { return $this->belongsTo(Regency::class,  'regency_id');  }
    public function district() { return $this->belongsTo(District::class, 'district_id'); }
    public function village()  { return $this->belongsTo(Village::class,  'village_id');  }
}