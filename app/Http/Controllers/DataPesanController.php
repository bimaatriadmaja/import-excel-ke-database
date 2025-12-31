<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPesan;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DataPesanImport;
use App\Exports\DataPesanTemplateExport;

class DataPesanController extends Controller
{
    /**
     * Tampilkan data pesan
     */
    public function index()
    {
        $dataPesan = DataPesan::orderBy('tanggal', 'desc')->get();
        return view('data_pesan.index', compact('dataPesan'));
    }

    /**
     * Import data dari Excel
     * (logic akan ditambahkan setelah Laravel Excel di-install)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new DataPesanImport, $request->file('file'));

        return redirect()
            ->route('data-pesan.index')
            ->with('success', 'Data berhasil diimport ke database.');
    }

    /**
     * Download template Excel
     */
    public function template()
    {
        return Excel::download(
            new DataPesanTemplateExport,
            'template_data_pesan.xlsx'
        );
    }
}
