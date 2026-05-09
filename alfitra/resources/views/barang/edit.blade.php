@extends('app.master')

@section('title', $title)

@section('content')
    <h1>{{ $title }}</h1>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <form action="{{ route('barang.edit', $barang->id) }}" method="GET">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Barang</label><br>
            <input type="text" name="nama_barang"
                value="{{ old('nama_barang', $barang->nama_barang) }}">
        </div>

        <div>
            <label>Harga</label><br>
            <input type="number" name="harga"
                value="{{ old('harga', $barang->harga) }}">
        </div>

        <div>
            <label>Stok</label><br>
            <input type="number" name="stok"
                value="{{ old('stok', $barang->stok) }}">
        </div>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
        </div>

        <br>
        <button type="submit">Update</button>
        <a href="{{ route('barang.index') }}">Kembali</a>
    </form>
@endsection