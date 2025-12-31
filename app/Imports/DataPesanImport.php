<?php

namespace App\Imports;

use App\Models\DataPesan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class DataPesanImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Konversi Excel date (serial number) ke format Y-m-d
            $tanggal = $row['tanggal'];
            if (is_numeric($tanggal)) {
                $tanggal = Date::excelToDateTimeObject($tanggal)->format('Y-m-d');
            } else {
                $tanggal = date('Y-m-d', strtotime($tanggal));
            }

            DataPesan::create([
                'tanggal'       => $tanggal,
                'no_hp_tujuan'  => $row['no_hp_tujuan'],
                'isi_pesan'     => $row['isi_pesan'],
                'status'        => filter_var($row['status'], FILTER_VALIDATE_BOOLEAN),
                'kode_pesan'    => $row['kode_pesan'],
                'no_rekening'   => $row['no_rekening'],
                'nama_nasabah'  => $row['nama_nasabah'],
            ]);
        }
    }
}
