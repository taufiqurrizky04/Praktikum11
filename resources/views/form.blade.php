<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa - Praktikum 11</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #ffffff; padding: 28px 32px; border-radius: 12px; box-shadow: 0 8px 24px rgba(15,23,42,0.08); width: 100%; max-width: 380px; }
        h2 { margin: 0 0 6px; color: #0f172a; font-size: 20px; text-align: center; }
        p.sub { margin: 0 0 20px; color: #64748b; font-size: 13px; text-align: center; }
        label { display: block; margin-top: 14px; font-size: 14px; font-weight: 600; color: #334155; }
        input { width: 100%; padding: 10px 12px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
        button { width: 100%; margin-top: 22px; padding: 11px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Input Data Mahasiswa</h2>
        <p class="sub">Praktikum11 — TAUFIQUR RIZKY RAHMADANI</p>

        <form action="{{ url('/simpan') }}" method="POST">
            @csrf
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" required>

            <button type="submit">Simpan ke Session</button>
        </form>
    </div>
</body>
</html>
