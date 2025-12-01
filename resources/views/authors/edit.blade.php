@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Editar Autor</h1>

    <form action="{{ route('authors.update', $author) }}" method="POST" class="bg-white p-6 shadow rounded">
        @csrf
        @method('PUT')

        <label class="block mb-2 font-semibold">Nombre del Autor</label>
        <input type="text" name="name" class="w-full border px-3 py-2 rounded" value="{{ $author->name }}" required>

        <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Actualizar</button>
    </form>
</div>
@endsection
