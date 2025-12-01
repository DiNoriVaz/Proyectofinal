@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Crear Autor</h1>

    <form action="{{ route('authors.store') }}" method="POST" class="bg-white p-6 shadow rounded">
        @csrf

        <label class="block mb-2 font-semibold">Nombre del Autor</label>
        <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>

        <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Guardar</button>
    </form>
</div>
@endsection
