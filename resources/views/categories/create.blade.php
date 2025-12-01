@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Crear Categoría</h1>

    <form action="{{ route('categories.store') }}" method="POST" class="bg-white p-4 shadow rounded">
        @csrf

        <label class="block mb-2 font-semibold">Nombre</label>
        <input type="text" name="name" class="w-full p-2 border rounded" required>


        <button class="bg-green-600 text-white px-4 py-2 rounded mt-4">Guardar</button>
    </form>

</div>
@endsection

