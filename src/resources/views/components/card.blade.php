
@props(['title'])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <div>
        <img src="{{ asset('assets/images/perro1.jpg') }}" alt="Servicio" width="128px">
        <p>{{ $slot }}</p>
    </div>
</div>