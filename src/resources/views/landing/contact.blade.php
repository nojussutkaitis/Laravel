@extends('landing.layouts.landing')
@section('title', 'Contact')

@section('header')
    <h1>Contacto</h1>
@endsection

@section('content')
    <img class="mapa" src="{{ asset('assets/images/mapa.png') }}" alt="Mapa de ubicación">

    <ul class="datos">
        <li>Teléfono: <a href="tel: 34 123 456 789">123 456 789</a></li>
        <li>Email: <a href="mailto:info@viajesbalticosnojus.com">info@viajesbalticosnojus.com</a></li>
        <li>Dirección: Calle Barón de Ruaya, 1, 2º piso, 46420 El Perelló, Valencia</li>
    </ul>
@endsection