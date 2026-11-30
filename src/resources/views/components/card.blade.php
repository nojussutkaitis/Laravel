@props(['title', 'image' => null , 'precio' => null, 'dias' => null, 'url' => null])

<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <div>
        <img src="{{ asset('assets/images/' . $image) }}" alt="{{ $title }}" width="128px">
        @isset($precio)
            <p class="precio">{{ $precio }} €</p>
        @endisset
        @isset($dias)
            <p>{{ $dias }} días de viaje</p>
        @endisset
        <p>{{ $slot }}</p>
        @isset($url)
            <a class="btn" href="{{ $url }}" target="_blank" rel="noopener">Más información</a>
        @endisset
    </div>
</div>