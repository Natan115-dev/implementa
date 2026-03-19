<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
    <h1>Lista de Alumnos</h1>
    <!-- {{$resultado}} -->

    <a href="{{ route('alumno.create') }}" class="btn btn-primary">Crear Alumnos</a>
    <table class="table table-hover"> 
    <thead>
        <tr>
            <th scope="col">Id</th>
            <th scope="col">Nombre</th>
            <th scope="col">Apellido</th>
            <th scope="col">Edad</th>
            <th scope="col">Editar</th>
            <th scope="col">Eliminar</th>
            <th scope="col">Eliminar 2</th>
        </tr>  
    </thead>
    <tbody>
    @foreach($resultado as $alumno)
    <tr>
        <td>{{ $alumno->id }}</td>
        <td>{{ $alumno->nombre }}</td>
        <td>{{ $alumno->apellido }}</td>
        <td>{{ $alumno->edad }}</td>
        <td><a href="/alumno/{{$alumno->id}}/edit" class="btn btn-success">Editar</a></td>
        <td><a href="/alumno/{{$alumno->id}}" class="btn btn-warning">Eliminar</a></td>

        <td>
            <form action="{{route ('alumno.destroy',$alumno->id)}}"method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar {{$alumno->id}}</button>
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