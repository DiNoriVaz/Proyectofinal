@extends('layouts.app')

@section('content')
<div class="bg-white p-6 shadow rounded">
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold">Usuarios</h2>
        <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Nuevo Usuario</a>
    </div>

    <table class="w-full mt-4">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-2">ID</th>
                <th class="p-2">Nombre</th>
                <th class="p-2">Email</th>
                <th class="p-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
            <tr class="border-b">
                <td class="p-2">{{ $u->id }}</td>
                <td class="p-2">{{ $u->name }}</td>
                <td class="p-2">{{ $u->email }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('users.edit', $u) }}" class="text-blue-600">Editar</a>

                    <form action="{{ route('users.destroy', $u) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
