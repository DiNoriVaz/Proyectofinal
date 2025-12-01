@extends('layouts.app')

@section('content')
<div class="bg-white p-6 shadow rounded">
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold">Libros</h2>
        <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Nuevo Libro</a>
    </div>

    <table class="w-full mt-4">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-2">ID</th>
                <th class="p-2">Título</th>
                <th class="p-2">Autor</th>
                <th class="p-2">Categoría</th>
                <th class="p-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $b)
            <tr class="border-b">
                <td class="p-2">{{ $b->id }}</td>
                <td class="p-2">{{ $b->titulo }}</td>
                <td class="p-2">{{ $b->author->nombre }}</td>
                <td class="p-2">{{ $b->category->nombre }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('books.edit', $b) }}" class="text-blue-600">Editar</a>

                    <form action="{{ route('books.destroy', $b) }}" method="POST">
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
