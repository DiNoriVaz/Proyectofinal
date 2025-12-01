@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Préstamo</h1>

    <p><strong>ID:</strong> {{ $loan->id }}</p>
    <p><strong>Monto:</strong> {{ $loan->amount }}</p>
    <p><strong>Usuario:</strong> {{ $loan->user->name }}</p>
    <p><strong>Fecha:</strong> {{ $loan->created_at }}</p>

    <a href="{{ route('loans.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
