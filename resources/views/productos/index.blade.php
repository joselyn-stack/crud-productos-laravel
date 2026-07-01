@extends('layouts.crud')

@section('titulo', 'Productos')

@section('contenido')

<div class="max-w-4xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Lista de Productos
        </h1>

        <a href="{{ route('productos.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Agregar Producto
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden text-center">

        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-center">ID</th>
                    <th class="p-3 text-center">Nombre</th>
                    <th class="p-3 text-center">Precio</th>
                    <th class="p-3 text-center">Stock</th>
                    <th class="p-3 whitespace-nowrap">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($productos as $producto)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ $producto->id }}</td>
                    <td class="p-3">{{ $producto->nombre }}</td>
                    <td class="p-3">S/ {{ $producto->precio }}</td>
                    <td class="p-3">{{ $producto->stock }}</td>

                    <td class="p-3 text-center">
                        <div class="inline-flex gap-3">

                            <a href="{{ route('productos.edit', $producto->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                Editar
                            </a>

                            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('¿Estás seguro de eliminar este producto?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                    Eliminar
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

@endsection


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h1>Lista de Productos</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('productos.create') }}">Agregar Producto</a>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->precio }}</td>
                <td>{{ $producto->stock }}</td>
                <td>
                    <a href="{{ route('productos.edit', $producto->id) }}">Editar</a>
                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html> -->