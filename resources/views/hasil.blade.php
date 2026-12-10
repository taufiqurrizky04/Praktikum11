<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Session Mahasiswa - Praktikum 11</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #ffffff; padding: 28px 32px; border-radius: 12px; box-shadow: 0 8px 24px rgba(15,23,42,0.08); width: 100%; max-width: 380px; }
        h2 { margin: 0 0 6px; color: #0f172a; font-size: 20px; text-align: center; }
        p.sub { margin: 0 0 20px; color: #64748b; font-size: 13px; text-align: center; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; }
        .row { margin: 8px 0; font-size: 14px; color: #1e293b; }
        .label { color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; display: block; }
        .val { font-size: 16px; font-weight: 600; color: #0f172a; margin-top: 2px; }
        a.btn { display: block; text-align: center; margin-top: 20px; padding: 11px; background: #0f172a; color: #fff; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600; }
        a.btn:hover { background: #334155; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data Mahasiswa</h2>
        <p class="sub">Data berikut berhasil diambil dari Session Laravel</p>

        <div class="box">
            <div class="row">
                <span class="label">Nama Lengkap</span>
                <div class="val">{{ $nama ?? 'Belum ada data di session' }}</div>
            </div>
            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 12px 0;">
            <div class="row">
                <span class="label">NIM</span>
                <div class="val">{{ $nim ?? 'Belum ada data di session' }}</div>
            </div>
        </div>

        <a href="{{ url('/form') }}" class="btn">Kembali ke Form Input</a>
    </div>
</body>
</html>
