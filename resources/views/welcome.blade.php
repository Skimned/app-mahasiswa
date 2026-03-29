<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0d0d0d;
            --paper: #f5f2eb;
            --accent: #c8ff00;
            --accent2: #ff4d00;
            --muted: #6b6860;
            --border: #d4cfc4;
            --card-bg: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--paper);
            font-family: 'DM Mono', monospace;
            color: var(--ink);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Decorative grid background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.4;
            pointer-events: none;
            z-index: 0;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            padding: 48px 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── Header ── */
        .site-header {
            display: flex;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 48px;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--ink);
        }

        .header-badge {
            background: var(--accent);
            color: var(--ink);
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            padding: 4px 10px;
            border: 1.5px solid var(--ink);
            border-radius: 2px;
            margin-bottom: 6px;
            display: inline-block;
        }

        .site-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(28px, 5vw, 48px);
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .header-sub {
            font-size: 11px;
            color: var(--muted);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-left: auto;
            padding-bottom: 4px;
        }

        /* ── Layout ── */
        .layout {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 768px) {
            .layout { grid-template-columns: 1fr; }
        }

        /* ── Form Card ── */
        .form-card {
            background: var(--ink);
            border-radius: 4px;
            overflow: hidden;
            position: sticky;
            top: 24px;
        }

        .form-card-header {
            padding: 16px 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .form-card-header .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .form-card-header .label {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #fff;
            margin-left: 4px;
        }

        .form-card-body {
            padding: 28px 24px;
        }

        .field-group {
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.45);
            margin-bottom: 8px;
        }

        .field-input {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 3px;
            color: #fff;
            font-family: 'DM Mono', monospace;
            font-size: 13px;
            padding: 10px 14px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .field-input:focus {
            border-color: var(--accent);
            background: rgba(200, 255, 0, 0.05);
        }

        .field-input::placeholder { color: rgba(255,255,255,0.2); }

        .btn-submit {
            width: 100%;
            background: var(--accent);
            color: var(--ink);
            border: none;
            border-radius: 3px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 13px;
            cursor: pointer;
            margin-top: 4px;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(200,255,0,0.35);
        }

        .btn-submit:active { transform: translateY(0); }

        /* ── Table Card ── */
        .table-card {
            background: var(--card-bg);
            border: 1.5px solid var(--ink);
            border-radius: 4px;
            overflow: hidden;
        }

        .table-card-header {
            padding: 16px 24px;
            border-bottom: 1.5px solid var(--ink);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--ink);
        }

        .table-card-header .label {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #fff;
        }

        .count-pill {
            background: var(--accent2);
            color: #fff;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.05em;
            padding: 3px 10px;
            border-radius: 50px;
        }

        .table-card-body {
            padding: 20px 24px;
        }

        .alert-success-custom {
            background: rgba(200,255,0,0.12);
            border: 1px solid rgba(200,255,0,0.4);
            border-left: 3px solid var(--accent);
            border-radius: 3px;
            padding: 10px 14px;
            font-size: 12px;
            letter-spacing: 0.04em;
            color: #3a5200;
            margin-bottom: 20px;
        }

        /* ── Table ── */
        .mhs-table {
            width: 100%;
            border-collapse: collapse;
        }

        .mhs-table thead tr {
            border-bottom: 2px solid var(--ink);
        }

        .mhs-table th {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 10px 16px 10px 0;
            text-align: left;
        }

        .mhs-table th:last-child { padding-right: 0; }

        .mhs-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }

        .mhs-table tbody tr:last-child { border-bottom: none; }

        .mhs-table tbody tr:hover {
            background: rgba(200,255,0,0.06);
        }

        .mhs-table td {
            padding: 14px 16px 14px 0;
            font-size: 13px;
            color: var(--ink);
        }

        .mhs-table td:last-child { padding-right: 0; }

        .nama-cell {
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 14px;
        }

        .nim-cell {
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 0.04em;
        }

        .jurusan-tag {
            display: inline-block;
            background: var(--paper);
            border: 1px solid var(--border);
            border-radius: 2px;
            font-size: 11px;
            padding: 3px 8px;
            letter-spacing: 0.04em;
        }

        .empty-state {
            text-align: center;
            padding: 48px 0;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 0.1em;
        }

        .empty-state .icon {
            font-size: 32px;
            margin-bottom: 12px;
            opacity: 0.4;
        }

        /* Row entrance animation */
        @keyframes rowIn {
            from { opacity: 0; transform: translateX(-8px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .mhs-table tbody tr {
            animation: rowIn 0.3s ease both;
        }

        .mhs-table tbody tr:nth-child(1) { animation-delay: 0.05s; }
        .mhs-table tbody tr:nth-child(2) { animation-delay: 0.10s; }
        .mhs-table tbody tr:nth-child(3) { animation-delay: 0.15s; }
        .mhs-table tbody tr:nth-child(4) { animation-delay: 0.20s; }
        .mhs-table tbody tr:nth-child(5) { animation-delay: 0.25s; }
        .mhs-table tbody tr:nth-child(n+6) { animation-delay: 0.30s; }

        /* Corner decoration */
        .corner-mark {
            position: fixed;
            bottom: 28px;
            right: 32px;
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--border);
            z-index: 1;
        }
    </style>
</head>
<body class="bg-light">

<div class="page-wrapper">

    <!-- Header -->
    <div class="site-header">
        <div>
            <span class="header-badge">Sistem Akademik</span>
            <h1>Manajemen<br>Mahasiswa</h1>
        </div>
        <span class="header-sub">Data &amp; Registrasi</span>
    </div>

    <div class="layout">

        <!-- Form: Tambah Mahasiswa -->
        <div class="form-card">
            <div class="form-card-header">
                <span class="dot" style="background:var(--accent2)"></span>
                <span class="dot" style="background:#ffcc00"></span>
                <span class="dot" style="background:#00e07a"></span>
                <span class="label">Tambah Mahasiswa</span>
            </div>
            <div class="form-card-body">
                <form action="/mahasiswa" method="POST">
                    @csrf
                    <div class="field-group">
                        <label class="field-label">Nama</label>
                        <input type="text" name="nama" class="field-input" placeholder="Nama lengkap…" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">NIM</label>
                        <input type="text" name="nim" class="field-input" placeholder="Nomor induk…" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Jurusan</label>
                        <input type="text" name="jurusan" class="field-input" placeholder="Program studi…" required>
                    </div>
                    <button type="submit" class="btn-submit">Simpan Data →</button>
                </form>
            </div>
        </div>

        <!-- Table: Daftar Mahasiswa -->
        <div class="table-card">
            <div class="table-card-header">
                <span class="label">Daftar Mahasiswa</span>
                <span class="count-pill">live</span>
            </div>
            <div class="table-card-body">

                @if(session('success'))
                    <div class="alert-success-custom">✓ {{ session('success') }}</div>
                @endif

                <table class="mhs-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $mhs)
                        <tr>
                            <td class="nama-cell">{{ $mhs->nama }}</td>
                            <td class="nim-cell">{{ $mhs->nim }}</td>
                            <td><span class="jurusan-tag">{{ $mhs->jurusan }}</span></td>
                        </tr>
                        @endforeach

                        @if($data->isEmpty() ?? count($data) === 0)
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <div class="icon">◎</div>
                                    Belum ada data mahasiswa.
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>

            </div>
        </div>

    </div>
</div>

<span class="corner-mark">© Akademik</span>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</script>
</body>
</html>