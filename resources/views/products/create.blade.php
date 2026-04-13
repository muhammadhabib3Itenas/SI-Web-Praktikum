@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white"><strong>Tambah Produk Baru</strong></div>
    <div class="card-body">
        <form action="/products" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Laptop Gaming" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" class="form-control" placeholder="Contoh: 15000000" min="0" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori <small class="text-muted">(bisa pilih lebih dari satu)</small></label>
                <select name="categories[]" multiple class="form-control" size="5">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Tahan Ctrl / Cmd untuk memilih lebih dari satu.</small>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success">Simpan</button>
                <a href="/admin" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection