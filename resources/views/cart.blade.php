@extends('layouts.main')

@section('title', 'Keranjang')

@section('content')
<h2 class="mb-4">🛒 Keranjang Belanja</h2>

@if(empty($cart) || count($cart) == 0)
    <div class="alert alert-info">
        Keranjang kamu kosong.
        <a href="/" class="alert-link">Lihat produk</a>
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                    @php $total += $item['price'] ?? 0; @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <a href="/cart/remove/{{ $id }}" class="btn btn-sm btn-danger"
                               onclick="return confirm('Hapus produk ini dari keranjang?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="2" class="text-end fw-bold">Total</td>
                        <td class="fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="/" class="btn btn-outline-secondary">← Lanjut Belanja</a>
        <button class="btn btn-success" onclick="alert('Fitur checkout belum tersedia.')">Checkout</button>
    </div>
@endif
@endsection