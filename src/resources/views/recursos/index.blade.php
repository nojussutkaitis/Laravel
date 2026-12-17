<h1>Listado de Recursos de Nojus Sutkaitis</h1>

<ul>
@foreach ($recursos as $recurso)
    <li>
        <strong>{{ $recurso->titulo }}</strong><br>
        Usuario: {{ $recurso->user->name }}<br>
        Descripción: {{ $recurso->descripcion }}
    </li>
@endforeach
</ul>