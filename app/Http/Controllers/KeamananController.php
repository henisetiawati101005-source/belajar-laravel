<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Komentar;

class KeamananController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mengisi data awal (Otomatis jika tabel kosong)
        if (Anggota::count() === 0) {
            $dataAwal = [
                ['kode_anggota' => 'AGT-001', 'nama' => 'Rizky Pratama', 'email' => 'rizky@kampus.ac.id', 'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-002', 'nama' => 'Siti Nabila', 'email' => 'siti@kampus.ac.id', 'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-003', 'nama' => 'Budi Hartono', 'email' => 'budi@kampus.ac.id', 'status' => 'Aktif'],
            ];
            foreach ($dataAwal as $row) {
                Anggota::firstOrCreate(['kode_anggota' => $row['kode_anggota']], $row);
            }
        }

        // 2. PENGAMANAN SQL INJECTION: Whitelist Kolom & Pencarian Aman
        $kolomDiizinkan = ['kode_anggota', 'nama'];
        $sortInput = $request->query('sort', 'kode_anggota');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_anggota';

        $keyword = $request->query('q');
        $query = Anggota::query();
        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_anggota', 'like', '%' . $keyword . '%')
                         ->orWhere('nama', 'like', '%' . $keyword . '%');
            });
        }
        $anggota = $query->orderBy($sort, 'asc')->get();

        // 3. Ambil data komentar
        $komentar = Komentar::latest()->get();

        return view('keamanan_lab', [
            'anggota' => $anggota,
            'komentar' => $komentar,
            'keyword' => $keyword,
            'sort' => $sort,
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        // PENGAMANAN XSS: Validasi input
        $validated = $request->validate([
            'pengirim' => 'required|string|max:60',
            'isi_komentar' => 'required|string|max:300',
        ]);

        Komentar::create($validated);

        return redirect('/lab-keamanan')->with('sukses', 'Komentar berhasil disimpan dan ditampilkan aman!');
    }
}