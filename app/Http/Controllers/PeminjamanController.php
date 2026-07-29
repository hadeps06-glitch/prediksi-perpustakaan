<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('buku')
                        ->latest()
                        ->get();

        $buku = Buku::all();

        return view('peminjaman.index', compact('peminjaman','buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id'=>'required',
            'tanggal_pinjam'=>'required',
            'jumlah'=>'required|numeric',
            'status'=>'required'
        ]);

        Peminjaman::create($request->all());

        return back()->with('success','Data berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Peminjaman::findOrFail($id)->delete();

        return back()->with('success','Data berhasil dihapus');
    }
}