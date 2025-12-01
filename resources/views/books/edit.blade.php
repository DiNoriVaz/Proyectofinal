@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">✏️ Editar Libro</h1>

    <form action="{{ route('books.update', $book) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="titulo" value="{{ $book->titulo }}"
               class="w-full border p-2 rounded" required>

        <select name="author_id" class="w-full border p-2 rounded" required>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" @selected($author->id == $book->author_id)>
                    {{ $author->name }}
                </option>
            @endforeach
        </select>

        <select name="category_id" class="w-full border p-2 rounded" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($category->id == $book->category_id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <input type="number" name="anio_publicacion"
               value="{{ $book->anio_publicacion }}"
               class="w-full border p-2 rounded" required>

        <button class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
            Actualizar
        </button>
    </form>
</div>
@endsection
