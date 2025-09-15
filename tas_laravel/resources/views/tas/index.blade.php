@extends('layout')

@section('content')
<div class="container mt-4">
    <h2 class="text-center text-primary">Daftar Tas</h2>
    <a href="{{ route('tas.create') }}" class="btn btn-success mb-3">Tambah Tas</a>
    <table class="table table-bordered table-striped">
        <tr>
            <th>Nama</th>
            <th>Merk</th>
            <th>Harga</th>
        </tr>
        @foreach ($tas as $t)
        <tr>
            <td>{{ $t->nama }}</td>
            <td>{{ $t->merk }}</td>
            <td>Rp {{ number_format($t->harga,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
