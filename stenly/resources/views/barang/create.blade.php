@extends('app.master')
@section('title', $title)
@section('sidebar')
    @parent
@endsection

@section('content')
    <h1>{{ $title }}</h1>
   <P>Buat form untuk menginsert data Barang</P> 
   
 {{-- Menampilkan error --}}
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('barang.create') }}" method="GET">
        @csrf

        <div>
            <label>Nama Barang</label><br>
            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}">
        </div>

        <div>
            <label>Harga</label><br>
            <input type="number" name="harga" value="{{ old('harga') }}">
        </div>

        <div>
            <label>Stok</label><br>
            <input type="number" name="stok" value="{{ old('stok') }}">
        </div>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
        </div>

        <br>
        <button type="submit">Simpan</button>
        <a href="{{ route('barang.index') }}">Kembali</a>
    </form>

@endsection