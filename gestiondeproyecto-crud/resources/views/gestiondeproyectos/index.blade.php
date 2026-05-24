<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h1 class="fw-bold text-dark">
                    GESTION DE PROYECTOS
                </h1>

                <a href="{{ route('gestiondeproyectos.create') }}"
                   class="btn btn-success">
                    + Nuevo Proyecto
                </a>

            </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre_proyecto</th>
            <th>Presupuesto</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gestiondeproyectos as $gestiondeproyecto)
        <tr>
            <td>{{ $gestiondeproyecto->id }}</td>
  
            <td>{{ $gestiondeproyecto->nombre_proyecto }}</td>
            <td>{{ $gestiondeproyecto->presupuesto }} BS</td>
            <td>{{ $gestiondeproyecto->estado }}</td>
            <td>
                
                <a href="{{ route('gestiondeproyectos.edit', $gestiondeproyecto->id) }}" class="btn btn-info me-2">Editar</a>
                <form action="{{ route('gestiondeproyectos.destroy', $gestiondeproyecto->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach

    </tbody>

</table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     
  
</body>
</html>


