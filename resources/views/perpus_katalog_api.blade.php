<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku E-Perpustakaan (Konsumen API)</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 900px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #2c3e50; }
        .badge-status { background: #27ae60; color: white; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 15px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
        .form-row input { flex: 1; padding: 9px; border: 1px solid #ccc; border-radius: 5px; min-width: 120px; }
        .btn-simpan { background: #3498db; color: white; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: white; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
        .link { margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Katalog Buku E-Perpustakaan</h2>
            <span class="badge-status" id="indikatorApi">API STATUS: -</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <!-- Form POST /api/buku -->
        <form id="formApiBuku" class="form-row">
            <input type="text" id="kode_buku" placeholder="Kode Buku (BK-001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Penulis" required>
            <input type="number" id="stok" min="0" placeholder="Stok" required>
            <button type="submit" class="btn-simpan">+ Simpan ke API</button>
        </form>

        <!-- Tabel dari GET /api/buku -->
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi API</th>
                </tr>
            </thead>
            <tbody id="tabelBodyApi">
                <tr><td colspan="5">Memuat data dari endpoint /api/buku...</td></tr>
            </tbody>
        </table>

        <div class="link"><a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard E-Perpustakaan</a></div>
    </div>

    <script>
        const API_URL = '/api/buku';

        // Mengamankan teks dari API sebelum dimasukkan ke innerHTML (mencegah XSS)
        function esc(teks) {
            const div = document.createElement('div');
            div.textContent = teks;
            return div.innerHTML;
        }

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        }

        function setIndikator(status) {
            const el = document.getElementById('indikatorApi');
            el.innerText = 'API STATUS: ' + status;
            el.style.background = status.startsWith('2') ? '#27ae60' : '#e74c3c';
        }

        // 1. GET /api/buku
        async function muatBuku() {
            const tbody = document.getElementById('tabelBodyApi');
            try {
                const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
                setIndikator(res.status + (res.ok ? ' OK' : ''));
                const json = await res.json();
                tbody.innerHTML = '';

                if (json.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5">Belum ada buku di dalam katalog.</td></tr>';
                    return;
                }

                json.data.forEach(buku => {
                    tbody.innerHTML += `
                        <tr>
                            <td><b>${esc(buku.kode_buku)}</b></td>
                            <td>${esc(buku.judul_buku)}</td>
                            <td>${esc(buku.penulis)}</td>
                            <td>${esc(buku.stok)}</td>
                            <td><button class="btn-hapus" onclick="hapusBuku(${Number(buku.id)})">Hapus (DELETE)</button></td>
                        </tr>
                    `;
                });
            } catch (err) {
                setIndikator('ERROR');
                tbody.innerHTML = '<tr><td colspan="5">Gagal memuat data dari API.</td></tr>';
            }
        }

        // 2. POST /api/buku
        document.getElementById('formApiBuku').addEventListener('submit', async function (e) {
            e.preventDefault();
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: document.getElementById('stok').value
            };

            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const json = await res.json();

            if (res.status === 201) {
                tampilkanPesan(json.pesan, true);
                this.reset();
                muatBuku();
            } else {
                // Tampilkan pesan error validasi 422 (mis. kode_buku kembar)
                let detail = json.pesan;
                if (json.errors) {
                    detail += ' ' + Object.values(json.errors).flat().join(' ');
                }
                tampilkanPesan(detail, false);
            }
        });

        // 3. DELETE /api/buku/{id}
        async function hapusBuku(id) {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();
            tampilkanPesan(json.pesan, res.ok);
            muatBuku();
        }

        muatBuku();
    </script>
</body>
</html>
`