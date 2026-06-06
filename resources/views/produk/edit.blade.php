<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="bg-blue-600 text-white p-4">
    <a href="/produk">Kembali</a>
</div>

<div class="p-6">

<h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

<form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow w-1/2">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $produk->nama }}"
        class="w-full border p-2 mb-3 rounded">

    <textarea name="deskripsi"
        class="w-full border p-2 mb-3 rounded">{{ $produk->deskripsi }}</textarea>

    <input type="number" name="harga" value="{{ $produk->harga }}"
        class="w-full border p-2 mb-3 rounded">

    @if($produk->gambar)
        <img src="{{ asset('storage/' . $produk->gambar) }}" 
             class="w-32 mb-3">
    @endif

    <input type="file" name="gambar"
        class="w-full border p-2 mb-3 rounded">

    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>

</div>
</body>
</html>