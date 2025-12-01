@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">➕ Registrar Libro</h1>

    <form action="{{ route('books.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="title" placeholder="Título"
               class="w-full border p-2 rounded" required>

        <select name="author_id" class="w-full border p-2 rounded" required>
            <option value="">Seleccione Autor</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>

        <select name="category_id" class="w-full border p-2 rounded" required>
            <option value="">Seleccione Categoría</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <input type="number" name="publication_year" placeholder="Año"
               class="w-full border p-2 rounded" required>

        <button class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700">
            Guardar
        </button>
    </form>
</div>
@endsection
