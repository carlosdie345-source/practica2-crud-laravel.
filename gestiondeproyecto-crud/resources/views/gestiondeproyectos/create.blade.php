<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gestion de proyectos</title>
</head>
<body>
    <h2>nueva proyecto</h2>
    <form action="{{ route('gestiondeproyectos.store') }}" method="POST">
        @csrf
        @include('gestiondeproyectos._form')
        <a href="{{route('gestiondeproyectos.index')}}">cancelar</a>
        <button type="submit">guardar</button>
    </form>

</body>
</html>