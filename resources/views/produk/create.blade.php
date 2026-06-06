<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #FAF8F4;
            --ink: #1A1714;
            --bark: #3D2B1F;
            --rust: #C1440E;
            --rust-light: #F4E8E2;
            --gold: #C9963A;
            --sage: #7A8C6E;
            --border: #E8E2D9;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--ink);
            padding: 0 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 1.4rem;
            color: var(--cream);
        }
        .navbar-brand span { color: var(--gold); }
        .navbar-links { display: flex; gap: 0.25rem; }
        .navbar-links a {
            color: rgba(250,248,244,0.55);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 0.9rem;
            border-radius: 6px;
            transition: all 0.18s;
        }
        .navbar-links a:hover { color: var(--cream); background: rgba(250,248,244,0.1); }

        /* ── BREADCRUMB ── */
        .breadcrumb-bar {
            padding: 1rem 2.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.83rem;
            color: #9A8F85;
            border-bottom: 1px solid var(--border);
            background: #fff;
        }
        .breadcrumb-bar a { color: var(--rust); text-decoration: none; font-weight: 500; }
        .breadcrumb-bar a:hover { text-decoration: underline; }
        .breadcrumb-sep { color: #C8BFB5; }

        /* ── LAYOUT ── */
        .page {
            max-width: 780px;
            margin: 0 auto;
            padding: 3rem 2rem 5rem;
        }
        .page-header { margin-bottom: 2.5rem; }
        .page-tag {
            display: inline-block;
            background: var(--rust-light);
            color: var(--rust);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            margin-bottom: 0.9rem;
        }
        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2.2rem;
            color: var(--ink);
            line-height: 1.15;
        }
        .page-title em { font-style: italic; color: var(--rust); }

        /* ── FORM CARD ── */
        .form-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 24px rgba(26,23,20,0.07);
            overflow: hidden;
        }
        .form-section {
            padding: 2rem 2.25rem;
        }
        .form-section + .form-section {
            border-top: 1px solid var(--border);
        }
        .section-label {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--sage);
            margin-bottom: 1.25rem;
        }

        /* ── FIELDS ── */
        .field { margin-bottom: 1.25rem; }
        .field:last-child { margin-bottom: 0; }
        .field label {
            display: block;
            font-size: 0.87rem;
            font-weight: 500;
            color: var(--bark);
            margin-bottom: 0.5rem;
        }
        .field label .required { color: var(--rust); margin-left: 2px; }
        .field input,
        .field textarea {
            width: 100%;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--cream);
            transition: all 0.18s;
            outline: none;
            -webkit-appearance: none;
        }
        .field input:focus,
        .field textarea:focus {
            border-color: var(--rust);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(193,68,14,0.1);
        }
        .field input::placeholder,
        .field textarea::placeholder { color: #BCB3A8; }
        .field textarea { resize: vertical; min-height: 110px; line-height: 1.6; }

        /* Price field with prefix */
        .price-wrapper { position: relative; }
        .price-prefix {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            padding: 0 0.9rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: #8A8078;
            background: #EDE8E0;
            border: 1.5px solid var(--border);
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        .price-wrapper input {
            padding-left: 3.5rem;
            border-radius: 0 8px 8px 0;
        }
        .price-wrapper input:focus { border-color: var(--rust); }

        /* File upload */
        .file-upload-area {
            border: 2px dashed #D8D0C5;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
            position: relative;
            background: #FDFBF8;
        }
        .file-upload-area:hover { border-color: var(--rust); background: var(--rust-light); }
        .file-upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .file-upload-icon {
            width: 44px; height: 44px;
            background: #EDE8E0;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.85rem;
        }
        .file-upload-icon svg { width: 22px; height: 22px; color: #9A8F85; }
        .file-upload-text { font-size: 0.9rem; color: var(--ink); font-weight: 500; margin-bottom: 0.3rem; }
        .file-upload-hint { font-size: 0.8rem; color: #9A8F85; }

        /* ── FORM FOOTER ── */
        .form-footer {
            padding: 1.5rem 2.25rem;
            background: #F7F3EE;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.8rem;
        }
        .btn-cancel {
            padding: 0.65rem 1.3rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #7A7268;
            background: transparent;
            border: 1px solid var(--border);
            text-decoration: none;
            transition: all 0.18s;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
        }
        .btn-cancel:hover { background: #EDE8E0; color: var(--ink); }
        .btn-submit {
            padding: 0.65rem 1.8rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            background: var(--rust);
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(193,68,14,0.3);
            letter-spacing: 0.01em;
        }
        .btn-submit:hover {
            background: #A83508;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(193,68,14,0.4);
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">Toko<span>.</span></div>
    <div class="navbar-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/produk">Produk</a>
    </div>
</nav>

<div class="breadcrumb-bar">
    <a href="/produk">Produk</a>
    <span class="breadcrumb-sep">›</span>
    <span>Tambah Produk</span>
</div>

<div class="page">
    <div class="page-header">
        <div class="page-tag">Produk Baru</div>
        <h1 class="page-title">Tambah <em>Produk</em></h1>
    </div>

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
        @csrf

        <div class="form-section">
            <p class="section-label">Informasi Produk</p>

            <div class="field">
                <label>Nama Produk <span class="required">*</span></label>
                <input type="text" name="nama" placeholder="cth. Kemeja Flanel Premium" value="{{ old('nama') }}">
            </div>

            <div class="field">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Jelaskan produk Anda...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="field">
                <label>Harga <span class="required">*</span></label>
                <div class="price-wrapper">
                    <span class="price-prefix">Rp</span>
                    <input type="number" name="harga" placeholder="0" value="{{ old('harga') }}" style="padding-left:3.5rem">
                </div>
            </div>
        </div>

        <div class="form-section">
            <p class="section-label">Foto Produk</p>
            <div class="field">
                <div class="file-upload-area">
                    <input type="file" name="gambar" accept="image/*">
                    <div class="file-upload-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                    </div>
                    <p class="file-upload-text">Klik atau seret gambar ke sini</p>
                    <p class="file-upload-hint">PNG, JPG, WEBP — Maks. 2MB</p>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('produk.index') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-submit">Simpan Produk</button>
        </div>
    </form>
</div>
</body>
</html>
