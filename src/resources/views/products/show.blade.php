@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <h2>{{ $product->name }}</h2>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <dl>
        <dt>Descripción</dt>
        <dd>{{ $product->description }}</dd>
        <dt>Precio</dt>
        <dd>{{ number_format((float) $product->price, 2, ',', '.') }} €</dd>
        <dt>Stock</dt>
        <dd>{{ $product->stock }}</dd>
    </dl>

    <a href="{{ route('product.edit', $product) }}">Editar</a>
    <a href="{{ route('product.index') }}">Volver al listado</a>
    <form action="{{ route('product.destroy', $product) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar</button>
    </form>
@endsection
