@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">➕ Registrar Préstamo</h1>

    <form action="{{ route('loans.store') }}" method="POST" class="space-y-4">
        @csrf

        <select name="user_id" class="w-full border p-2 rounded" required>
            <option value="">Seleccione Usuario</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <select name="book_id" class="w-full border p-2 rounded" required>
            <option value="">Seleccione Libro</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}">{{ $book->titulo }}</option>
            @endforeach
        </select>

        <button class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700">
            Registrar
        </button>
    </form>
</div>
@endsection
