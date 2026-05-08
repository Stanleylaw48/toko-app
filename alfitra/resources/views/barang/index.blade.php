<h1>Data Barang</h1>

<a href="/barang/create">Tambah</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->nama_barang }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>
            <a href="/barang/{{ $d->id }}/edit">Edit</a>

            <form action="/barang/{{ $d->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button>Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>