<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\PeminjamanImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:20480'
        ]);

        try {

            Excel::import(new PeminjamanImport, $request->file('file'));

            return redirect()
                ->back()
                ->with('success', 'Data berhasil diimport.');

        } catch (\Throwable $e) {

            Log::error('IMPORT EXCEL GAGAL', [
                'pesan' => $e->getMessage(),
                'file' => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Import gagal. Silakan periksa log Laravel.');
        }
    }
}
