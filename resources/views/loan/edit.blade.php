@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Préstamo</h1>

    <form action="{{ route('loans.update', $loan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Monto</label>
            <input type="number" name="amount" class="form-control" value="{{ $loan->amount }}" required>
        </div>

        <div class="mb-3">
            <label>Usuario</label>
            <select name="user_id" class="form-control" required>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ $loan->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
