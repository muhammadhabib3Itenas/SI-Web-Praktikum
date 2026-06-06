<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: system-ui, -apple-system, 'DM Sans', sans-serif; background:#FAF8F4; color:#1A1714; }
        .container { max-width:900px; margin:3rem auto; padding:0 1rem; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; }
        .grid { display:grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:1rem; }
        .card { background:#fff; border:1px solid #E8E2D9; border-radius:10px; padding:1rem; }
        .card img { width:100%; height:140px; object-fit:cover; border-radius:6px; }
        .card h3 { margin:0.5rem 0; font-size:1rem; }
        .actions { display:flex; gap:0.5rem; margin-top:0.5rem; }
        .btn { padding:0.4rem 0.6rem; border-radius:6px; text-decoration:none; font-size:0.875rem; }
        .btn-edit { background:#2D6A2D; color:#fff; }
        .btn-show { background:#C9963A; color:#fff; }
        .btn-delete { background:#C1440E; color:#fff; border:none; cursor:pointer; }
        .toolbar a { background:#fff; border:1px solid #E8E2D9; padding:0.5rem 0.75rem; border-radius:8px; text-decoration:none; color:#1A1714; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Daftar Produk</h1>
        <div class="toolbar">
            <a href="{{ route('produk.create') }}">Tambah Produk</a>
        </div>
    </div>

    @if(session('status'))
        <div style="margin-bottom:1rem;background:#EBF5EB;border:1px solid #D7ECD7;padding:0.75rem;border-radius:6px;color:#2D6A2D;">{{ session('status') }}</div>
    @endif

    @if($produks->isEmpty())
        <div class="card">Belum ada produk. <a href="{{ route('produk.create') }}">Tambahkan produk pertama</a>.</div>
    @else
        <div class="grid">
            @foreach($produks as $produk)
                <div class="card">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}">
                    @else
                        <div style="width:100%;height:140px;background:#F7F3EE;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#9A8F85;">No image</div>
                    @endif
                    <h3>{{ $produk->nama }}</h3>
                    <div style="font-size:0.9rem;color:#7A7268">Rp {{ number_format($produk->harga,0,',','.') }}</div>
                    <p style="font-size:0.9rem;color:#555;margin-top:0.5rem;">{{ Str::limit($produk->deskripsi, 80) }}</p>
                    <div class="actions">
                        <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-show">Lihat</a>
                        <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    