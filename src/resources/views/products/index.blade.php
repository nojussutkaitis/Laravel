@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <h2>Productos</h2>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <p><a href="{{ route('product.create') }}">Crear producto</a></p>

    @forelse ($products as $product)
        @if ($loop->first)
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
        @endif
                    <tr>
                        <td><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></td>
                        <td>{{ $product->description }}</td>
                        <td>{{ number_format((float) $product->price, 2, ',', '.') }} €</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('product.edit', $product) }}">Editar</a>
                            <form action="{{ route('product.destroy', $product) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
        @if ($loop->last)
                </tbody>
            </table>
        @endif
    @empty
        <p>No hay productos disponibles.</p>
    @endforelse
@endsection
