@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Autores</h1>

    <a href="{{ route('authors.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-4 inline-block">
        + Nuevo Autor
    </a>

    <div class="bg-white shadow rounded p-4">
        <table class="min-w-full">
            <thead>
                <tr class="border-b">
                    <th class="py-2 text-left">ID</th>
                    <th class="py-2 text-left">Nombre</th>
                    <th class="py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($authors as $author)
                <tr class="border-b">
                    <td class="py-2">{{ $author->id }}</td>
                    <td class="py-2">{{ $author->name }}</td>
                    <td class="py-2 flex gap-2">
                        <a href="{{ route('authors.edit', $author) }}" class="text-blue-600 hover:underline">Editar</a>
                        <form action="{{ route('authors.destroy', $author) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Borrar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
