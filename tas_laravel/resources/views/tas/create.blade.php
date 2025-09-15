@extends('layouts.app')

@section('content')
<div class="card shadow-sm p-4">
    <h3 class="mb-4 text-center text-primary">Tambah Data Tas</h3>

    <form action="{{ route('tas.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="nama">Nama Tas</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama tas" required>
        </div>

        <div class="form-group mb-3">
            <label for="merk">Merk Tas</label>
            <input type="text" name="merk" class="form-control" placeholder="Masukkan merk tas" required>
        </div>

        <div class="form-group mb-3">
            <label for="harga">Harga Tas</label>
            <input type="number" name="harga" class="form-control" placeholder="Masukkan harga tas" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('tas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
