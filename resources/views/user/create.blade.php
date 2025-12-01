@extends('layouts.app')

@section('content')
<div class="bg-white p-6 shadow rounded max-w-xl mx-auto">

    <h2 class="text-2xl font-bold mb-4">Crear Usuario</h2>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="font-bold">Nombre:</label>
            <input name="name" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="font-bold">Email:</label>
            <input type="email" name="email" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="font-bold">Contraseña:</label>
            <input type="password" name="password" class="w-full p-2 border rounded" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
    </form>

</div>
@endsection
