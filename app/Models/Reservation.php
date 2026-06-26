<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'no_telepon',
        'jumlah_tamu',
        'tanggal_reservasi',
        'table_id',
        'status',
        'catatan'
    ];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}
