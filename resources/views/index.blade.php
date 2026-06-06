@extends('layouts.main')
@include('modal.wishlist')

@section('content')
<div class="hero text-center text-white d-flex align-items-center">
    <div class="container">
        <h1>Sistem Manajemen Kafe</h1>
        <p>Kelola Data Minuman dan Menu dengan Mudah</p>
    </div>
</div>

<div class="container mt-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h5>Total Produk</h5>
                    <h2 id="total-produk">3</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h5>Stok Tersedia</h5>
                    <h2 id="total-stok">27</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h5>Kategori</h5>
                    <h2>3</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3 align-items-center">
        <h3 class="mb-4">Daftar Minuman</h3>
        <a href="{{ route('products')}}" class="btn btn-primary me-2">Lihat Semua Produk</a>
    </div>
    <div class="row" id="container-barang">

        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-img-top bg-warning d-flex align-items-center justify-content-center" style="height: 250px;">
                    <span class="text-white fs-4">Latte</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Latte Coffee</h5>
                    <p class="card-text harga-text">Harga: Rp 28.000</p>
                    <p class="card-text stok-text">Stok: 10</p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                        <button class="btn btn-outline-danger btn-wishlist w-50">❤️ Wishlist</button>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-img-top bg-success d-flex align-items-center justify-content-center" style="height: 250px;">
                    <span class="text-white fs-4">Espresso</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Espresso</h5>
                    <p class="card-text harga-text">Harga: Rp 22.000</p>
                    <p class="card-text stok-text">Stok: 7</p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                        <button class="btn btn-outline-danger btn-wishlist w-50">❤️ Wishlist</button>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-img-top bg-info d-flex align-items-center justify-content-center" style="height: 250px;">
                    <span class="text-white fs-4">Iced Tea</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Iced Tea</h5>
                    <p class="card-text harga-text">Harga: Rp 15.000</p>
                    <p class="card-text stok-text">Stok: 10</p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                        <button class="btn btn-outline-danger btn-wishlist w-50">❤️ Wishlist</button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
</div>
@endsection