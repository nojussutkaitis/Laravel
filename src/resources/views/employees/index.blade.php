<!DOCTYPE html>
<html lang="es">
<head>
    <title>{{ $title  }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Total de registros: {{ $employees->count() }}</p>
    @if ($employees->isEmpty())
        <p>NO HAY EMPLEADOS NOJUS SUTKAITIS</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ $employee->emp_birth_date->age }}</td>
                        <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>