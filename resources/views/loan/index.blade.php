@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">📄 Préstamos</h1>
        <a href="{{ route('loans.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
           ➕ Nuevo Préstamo
        </a>
    </div>

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 border">Usuario</th>
                <th class="p-3 border">Libro</th>
                <th class="p-3 border">Fecha</th>
                <th class="p-3 border">Acciones</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($loans as $loan)
            <tr>
                <td class="p-3 border">{{ $loan->user->name }}</td>
                <td class="p-3 border">{{ $loan->book->titulo }}</td>
                <td class="p-3 border">{{ $loan->created_at->format('Y-m-d') }}</td>
                <td class="p-3 border">
                    <form action="{{ route('loans.destroy', $loan) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline" onclick="return confirm('¿Eliminar?')">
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
