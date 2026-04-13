@extends('layouts.main')

@section('title', 'Admin Panel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Panel</h2>
    <a href="/products/create" class="btn btn-success">+ Tambah Produk</a>
</div>

{{-- PRODUK --}}
<div class="card shadow-sm mb-5">
    <div class="card-header bg-dark text-white">
        <strong>Daftar Produk</strong>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-secondary">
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
                                onclick="return confirm('Hapus produk {{ $p->name }}?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- KATEGORI --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <strong>Kelola Kategori</strong>
    </div>
    <div class="card-body">
        <form action="/categories" method="POST" class="mb-3">
            @csrf
            <div class="input-group" style="max-width: 400px;">
                <input type="text" name="name" class="form-control" placeholder="Nama kategori baru" required>
                <button class="btn btn-primary">Tambah</button>
            </div>
        </form>

        @if(count($categories) == 0)
            <p class="text-muted">Belum ada kategori.</p>
        @else
        <ul class="list-group" style="max-width: 400px;">
            @foreach($categories as $cat)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $cat->name }}
                <form action="/categories/{{ $cat->id }}" method="POST"
                      onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</div>
@endsection