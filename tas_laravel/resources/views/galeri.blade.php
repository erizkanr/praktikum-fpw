@extends('layout')

@section('content')
<div class="container mt-5">
    <h2 class="text-center text-info">Galeri Tas</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <img src="{{ asset('images/tas1.jpeg') }}" class="img-fluid rounded shadow" alt="Tas 1">
            <p>Tas 1</p>
        </div>
        <div class="col-md-4 mb-3">
            <img src="{{ asset('images/tas2.jpeg') }}" class="img-fluid rounded shadow" alt="Tas 2">
            <p>Tas 2</p>
        </div>
        <div class="col-md-4 mb-3">
            <img src="{{ asset('images/tas3.jpeg') }}" class="img-fluid rounded shadow" alt="Tas 3">
            <p>Tas 3</p>
        </div>
    </div>
</div>
@endsection
