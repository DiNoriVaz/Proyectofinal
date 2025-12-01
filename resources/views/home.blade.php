<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-center items-center h-screen">
        <div class="bg-white p-10 shadow-xl rounded-xl text-center">
            <h1 class="text-4xl font-bold mb-4 text-blue-600">
                📚 Sistema de Biblioteca
            </h1>
            <p class="text-gray-700 mb-6">
                Bienvenido al sistema. Selecciona una sección:
            </p>

            <div class="flex justify-center gap-4">
                <a href="/users" class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-700">
                    Usuarios
                </a>

                <a href="/loans" class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-700">
                    Préstamos
                </a>

                <a href="/books" class="px-6 py-3 bg-purple-500 text-white rounded-lg hover:bg-purple-700">
                    Libros
                </a>
            </div>
        </div>
    </div>

</body>
</html>
