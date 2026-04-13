@extends('layouts.main')

@section('title', 'Kelola Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Produk</h2>
    <a href="/products/create" class="btn btn-success">+ Tambah Produk</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}</td>
                    <td>
                        @foreach($p->categories as $c)
                            <span class="badge bg-secondary">{{ $c->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <a href="/products/{{ $p->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/products/{{ $p->id }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus produk ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection