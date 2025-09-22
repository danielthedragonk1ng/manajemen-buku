@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Buku</h1>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{{ $buku['judul'] }}</h3>
            <p class="card-text"><strong>Penulis:</strong> {{ $buku['penulis'] }}</p>
            <p class="card-text"><strong>ISBN:</strong> {{ $buku['isbn'] }}</p>
            <p class="card-text"><strong>Tahun Terbit:</strong> {{ $buku['tahun'] }}</p>
            <p class="card-text"><strong>Deskripsi:</strong> {{ $buku['deskripsi'] }}</p>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('buku.edit', $buku['id']) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('buku.destroy', $buku['id']) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus buku ini?')">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
