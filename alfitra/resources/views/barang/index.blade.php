@extends('app.master')
@section('title', $title)
@section('sidebar')
    @parent
@endsection

@section('content')
    <h1>{{ $title }}</h1>
    @foreach ($listbarang as $item)
        <li> {{$item->nama_barang}} | {{ $item->harga }}</li>
    @endforeach
@endsection