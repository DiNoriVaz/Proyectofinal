@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Editar Categoría</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white p-4 shadow rounded">
        @csrf
        @method('PUT')

        <label class="block mb-2 font-semibold">Nombre</label>
        <input type="text" name="name" class="w-full p-2 border rounded" value="{{ $category->name }}" required>

        <button class="bg-blue-600 text-white px-4 py-2 rounded mt-4">Actualizar</button>
    </form>
</div>
@endsection
