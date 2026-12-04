<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // QUERY DATA PEMINJAMAN
        $query = Peminjaman::with(['buku', 'anggota']);

        // PENCARIAN NAMA ANGGOTA, NIM, ATAU JUDUL BUKU
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('anggota', function ($anggota) use ($keyword) {
                    $anggota->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%");
                })
                ->orWhereHas('buku', function ($buku) use ($keyword) {
                    $buku->where('judul', 'like', "%{$keyword}%");
                });
            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // FILTER TANGGAL MULAI
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_mulai);
        }

        // FILTER TANGGAL SELESAI
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_selesai);
        }

        // AMBIL DATA DENGAN PAGINATION
        $peminjaman = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // DATA UNTUK FORM TAMBAH PEMINJAMAN
        $buku = Buku::orderBy('judul')->get();
        $anggota = Anggota::orderBy('nama')->get();

        return view('peminjaman.index', compact(
            'peminjaman',
            'buku',
            'anggota'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:dipinjam,kembali',
        ]);

        DB::transaction(function () use ($validated) {
            $buku = Buku::where('id', $validated['buku_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $validated['status'] === 'dipinjam' &&
                $buku->stok < $validated['jumlah']
            ) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi. Stok tersedia: ' . $buku->stok
                ]);
            }

            if ($validated['status'] === 'dipinjam') {
                $buku->decrement('stok', $validated['jumlah']);
            }

            Peminjaman::create($validated);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:dipinjam,kembali'
        ]);

        DB::transaction(function () use ($validated, $id) {
            $peminjaman = Peminjaman::lockForUpdate()
                ->findOrFail($id);

            $buku = Buku::where('id', $peminjaman->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusLama = $peminjaman->status;
            $statusBaru = $validated['status'];

            if ($statusLama === 'dipinjam' && $statusBaru === 'kembali') {
                $buku->increment('stok', $peminjaman->jumlah);
            }

            if ($statusLama === 'kembali' && $statusBaru === 'dipinjam') {
                if ($buku->stok < $peminjaman->jumlah) {
                    throw ValidationException::withMessages([
                        'status' => 'Stok buku tidak mencukupi untuk mengaktifkan peminjaman kembali.'
                    ]);
                }

                $buku->decrement('stok', $peminjaman->jumlah);
            }

            $peminjaman->update([
                'status' => $statusBaru
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::lockForUpdate()
                ->findOrFail($id);

            if ($peminjaman->status === 'dipinjam') {
                $buku = Buku::where('id', $peminjaman->buku_id)
                    ->lockForUpdate()
                    ->first();

                if ($buku) {
                    $buku->increment('stok', $peminjaman->jumlah);
                }
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
