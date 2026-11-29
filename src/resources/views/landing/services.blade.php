@extends('landing.layouts.landing')
@section('title', 'Services')

@section('header')
    <h1>Nuestros viajes</h1>
@endsection

@section('content')
    <div class="tarjetas">
        <x-card class title="Vilna" image="lituania.png" precio="499" dias="5"
                url="https://es.wikipedia.org/wiki/Vilna">
            La ciudad del Frio, con la capital de Vilnius.
        </x-card>

        <x-card title="Letonia" image="letonia.jpg" precio="429" dias="4"
                url="https://es.wikipedia.org/wiki/Riga">
            Riga y su casco antiguo medieval, con la Casa de los Cabezas Negras.
        </x-card>

        <x-card title="Estonia" image="estonia.jpg" precio="349" dias="3"
                url="https://es.wikipedia.org/wiki/Tallin">
            Tallin, una ciudad de cuento con murallas, torres y calles empedradas.
        </x-card>
    </div>
@endsection