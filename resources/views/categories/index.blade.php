@extends('layouts.app')


@section('content')
<div class="max-w-5xl mx-auto p-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Categorías</h1>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            + Nueva Categoría
        </a>
    </div>

    <table class="w-full bg-white shadow rounded">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($categories as $cat)
            <tr class="border-b">
                <td class="p-3">{{ $cat->id }}</td>
                <td class="p-3">{{ $cat->name }}</td>
                <td class="p-3">
                    <a href="{{ route('categories.edit', $cat) }}" class="text-blue-600">Editar</a>

                    <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 ml-2" onclick="return confirm('¿Eliminar categoría?')">
                            Eliminar
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
