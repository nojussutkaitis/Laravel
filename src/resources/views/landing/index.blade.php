@extends('landing.layouts.landing')
@section('title', 'Home')

@section('header')
    <h1>Viajes Balticos Nojus Sutkaitis</h1>
@endsection

@section('content')
    <div class="portada">
        <a class="btn" href="{{ route('services') }}">Explora nuestros viajes</a>
    </div>
@endsection


