<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="page-wrap page-wrap-md">
        <div class="badge-tag badge-gold">Dashboard</div>
        <h1 class="page-title">Halo, {{ Auth::user()->name }}!</h1>

        <div class="form-card" style="margin-top:1.5rem;">
            <div class="form-section">
                <p class="form-section-label">Produk Anda</p>

                @if(isset($produks) && $produks->isNotEmpty())
                    <div style="display:grid;gap:1rem;">
                        @foreach($produks as $produk)
                            <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem;border:1px solid #E4DDD5;border-radius:14px;">
                                <div>
                                    <div style="font-weight:600;">{{ $produk->nama }}</div>
                                    <div style="font-size:0.9rem;color:#7A7268;margin-top:0.25rem;">Rp {{ number_format($produk->harga,0,',','.') }}</div>
                                </div>
                                <div style="display:flex;gap:0.5rem;">
                                    <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-ghost">Lihat</a>
                                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-sage">Edit</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-success" style="margin-top:0.75rem;">
                        <div>Belum ada produk tersedia. Tambahkan produk pertama Anda sekarang.</div>
                    </div>
                @endif
            </div>

            <div class="form-footer">
                <a href="{{ route('produk.create') }}" class="btn btn-rust">Tambah Produk</a>
            </div>
        </div>
    </div>
</x-app-layout>
