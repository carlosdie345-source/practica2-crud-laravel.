<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edite su proyecto</title>
</head>
<body>
    <h2>
    editar proyecto
    </h2>
    <form action="{{route('gestiondeproyectos.update', $gestiondeproyecto->id)}}" method="POST">
        @csrf
        @method('PUT')
        <!-- Include the same form fields as in the create view -->
         @include('gestiondeproyectos._form')
        <a href="{{route('gestiondeproyectos.index')}}">cancelar</a>
        <button type="submit">guardar</button>
    </form>
</body>
</html>