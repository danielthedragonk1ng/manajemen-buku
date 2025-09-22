@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Buku</h1>
    <a href="{{ route('buku.create') }}" class="btn btn-success mb-3">Tambah Buku</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>ISBN</th>
                <th>Tahun Terbit</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukus as $buku)
            <tr>
                <td>{{ $buku['id'] }}</td>
                <td>{{ $buku['judul'] }}</td>
                <td>{{ $buku['penulis'] }}</td>
                <td>{{ $buku['isbn'] }}</td>
                <td>{{ $buku['tahun'] }}</td>
                <td>{{ $buku['deskripsi'] }}</td>
                <td>
                    <a href="{{ route('buku.show', $buku['id']) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('buku.edit', $buku['id']) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('buku.destroy', $buku['id']) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus buku ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
