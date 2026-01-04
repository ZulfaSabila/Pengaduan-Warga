<?php                   //Nama: Alma Inna_202312057
namespace App\Exports;

use App\Models\Pengaduan;
use Maatwebsite\Excel\Concerns\FromCollection;

class PengaduanExport implements FromCollection
{
    public function collection()
    {
        return Pengaduan::select('id','judul','isi_laporan','status')->get();
    }
}
