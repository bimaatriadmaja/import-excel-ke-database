<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPesan extends Model
{
    protected $table = 'data_pesan';

    protected $fillable = [
        'tanggal',
        'no_hp_tujuan',
        'isi_pesan',
        'status',
        'kode_pesan',
        'no_rekening',
        'nama_nasabah',
    ];
}
