<?php               //Nama : Raihana_202312068

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id', 'judul', 'isi_laporan', 'foto', 'status', 'balasan_admin'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}