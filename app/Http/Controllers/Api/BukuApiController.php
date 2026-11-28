<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    // GET /api/buku -> seluruh koleksi buku (200 OK)
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return response()->json([
            'status'      => true,
            'pesan'       => 'Daftar katalog buku berhasil diambil',
            'jumlah_data' => $bukus->count(),
            'data'        => $bukus
        ], 200);
    }

    // POST /api/buku -> simpan buku baru (201 Created / 422 jika validasi gagal)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|max:30|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:255',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal! Periksa kembali data buku yang dikirim.',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku = Buku::create($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Buku baru berhasil ditambahkan ke katalog (201 Created)!',
            'data'   => $buku
        ], 201);
    }

    // GET /api/buku/{id} -> detail satu buku (200 OK / 404 Not Found)
    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Data buku dengan ID tersebut tidak ditemukan!'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan'  => 'Detail buku ditemukan',
            'data'   => $buku
        ], 200);
    }

    // PUT /api/buku/{id} -> perbarui informasi buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Data buku tidak ditemukan!'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|max:30|unique:bukus,kode_buku,' . $id,
            'judul_buku' => 'required|string|max:255',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal saat memperbarui data buku!',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku->update($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Data buku berhasil diperbarui!',
            'data'   => $buku
        ], 200);
    }

    // DELETE /api/buku/{id} -> hapus buku
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Data buku tidak ditemukan!'
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan'  => 'Data buku berhasil dihapus dari katalog!'
        ], 200);
    }
}
