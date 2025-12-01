<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-blue-700 text-white p-4 shadow">
        <div class="container mx-auto flex justify-between">
            <h1 class="font-bold text-xl">📚 Biblioteca</h1>

            <div class="space-x-4">
                <a href="/home" class="hover:underline">Inicio</a>
                <a href="/users" class="hover:underline">Usuarios</a>
                <a href="/books" class="hover:underline">Libros</a>
                <a href="/authors" class="hover:underline">Autores</a>
                <a href="/categories" class="hover:underline">Categorías</a>
                <a href="/loans" class="hover:underline">Préstamos</a>
            </div>
        </div>
    </nav>

    <!-- CONTENIDO -->
    <div class="container mx-auto mt-6">
        @yield('content')
    </div>

</body>
</html>
