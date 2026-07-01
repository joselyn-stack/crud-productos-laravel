@extends('layouts.crud')

@section('titulo', 'Editar Producto')

@section('contenido')

<div class="max-w-4xl mx-auto p-6">

    <div class="bg-white rounded-lg shadow p-6">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Editar Producto
        </h1>

        <form action="{{ route('productos.update', $producto->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nombre" class="block font-medium text-gray-700 mb-2">
                    Nombre
                </label>

                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div class="mb-4">
                <label for="precio" class="block font-medium text-gray-700 mb-2">
                    Precio
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="precio"
                    id="precio"
                    value="{{ old('precio', $producto->precio) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div class="mb-6">
                <label for="stock" class="block font-medium text-gray-700 mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    id="stock"
                    value="{{ old('stock', $producto->stock) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
                >
                    Actualizar
                </button>

                <a
                    href="{{ route('productos.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg"
                >
                    Volver
                </a>

            </div>

        </form>

    </div>

</div>

@endsection