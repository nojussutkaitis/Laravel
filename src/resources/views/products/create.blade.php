@extends('layouts.app')

@section('title', 'Crear producto')

@section('content')
    <h2>Crear producto</h2>

    @if ($errors->any())
        <div role="alert">
            <p>Revisa los siguientes errores:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Nombre</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required>
        </div>
        <div>
            <label for="description">Descripción</label>
            <textarea id="description" name="description" required>{{ old('description') }}</textarea>
        </div>
        <div>
            <label for="price">Precio</label>
            <input id="price" type="number" name="price" value="{{ old('price') }}" min="0" max="999999.99" step="0.01" required>
        </div>
        <div>
            <label for="stock">Stock</label>
            <input id="stock" type="number" name="stock" value="{{ old('stock') }}" min="0" step="1" required>
        </div>
        <button type="submit">Guardar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
