<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Produk
        </h2>
    </x-slot>

    <div class="page-wrap page-wrap-md">
        <div class="badge-tag badge-sage">Detail Produk</div>
        <h1 class="page-title">{{ $produk->nama }}</h1>

        <div class="form-card" style="margin-top:1.5rem;">
            <div class="form-section">
                <div class="current-image-row">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}">
                    @else
                        <div style="width:72px; height:72px; display:flex; align-items:center; justify-content:center; background:#F4E8E2; color:#7A7268; border-radius:12px;">No</div>
                    @endif
                    <div class="current-image-info">
                        <div class="ci-label">Informasi Produk</div>
                        <div class="ci-note">Detail lengkap produk ditampilkan di sini.</div>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">Nama Produk</label>
                    <p>{{ $produk->nama }}</p>
                </div>

                <div class="field">
                    <label class="field-label">Deskripsi</label>
                    <p>{{ $produk->deskripsi ?: '-' }}</p>
                </div>

                <div class="field">
                    <label class="field-label">Harga</label>
                    <p>Rp {{ number_format($produk->harga,0,',','.') }}</p>
                </div>
            </div>

            <div class="form-footer" style="justify-content: flex-start; gap: 0.75rem;">
                <a href="{{ route('dashboard') }}" class="btn btn-ghost">Kembali ke Dashboard</a>
                <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-sage">Edit Produk</a>
            </div>
        </div>
    </div>
</x-app-layout>
