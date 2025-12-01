@extends('layouts.app')

@section('content')
<div class="bg-white p-6 shadow rounded max-w-xl mx-auto">

    <h2 class="text-2xl font-bold mb-4">Editar Usuario</h2>

    <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="font-bold">Nombre:</label>
            <input name="name" value="{{ $user->name }}" class="w-full p-2 border rounded">
        </div>

        <div>
            <label class="font-bold">Email:</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full p-2 border rounded">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Actualizar</button>
    </form>

</div>
@endsection
