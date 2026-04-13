@extends('layouts.main')

@section('title', 'Produk')

@section('content')
<h2 class="mb-4">Daftar Produk</h2>

@if(count($products) == 0)
    <div class="alert alert-info">Belum ada produk tersedia.</div>
@else
<div class="row">
    @foreach($products as $p)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $p->name }}</h5>
                <p class="card-text text-success fw-bold">
                    Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}
                </p>
                <div class="mb-3">
                    @foreach($p->categories as $c)
                        <span class="badge bg-secondary">{{ $c->name }}</span>
                    @endforeach
                </div>
                <div class="mt-auto">
                    <a href="/cart/add/{{ $p->id }}" class="btn btn-primary w-100">
                        🛒 Tambah ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection