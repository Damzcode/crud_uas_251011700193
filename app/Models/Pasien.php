<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $primaryKey = 'id_pasien';
    protected $fillable = ['gambar','nama_pasien','diagnosa','dokter','tanggal_kunjungan'];
    protected $casts = ['tanggal_kunjungan' => 'date'];

    public function getKodeAttribute()
    {
        return 'RM' . str_pad($this->id_pasien, 4, '0', STR_PAD_LEFT);
    }
}