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
    <h1>Lista de Clientes</h1>
    
    <a href="cliente/create" class="btn btn-outline-primary">Crear Cliente</a>
    <table class="table table-hover"> 
    <thead>
        <tr>
            <th scope="col">Id</th>
            <th scope="col">Codigo Cliente</th>
            <th scope="col">Nombre Cliente</th>
            <th scope="col">Apellido Cliente</th>
            <th scope="col">Ciudad Cliente</th>
            <th scope="col">Editar</th>
            <th scope="col">Eliminar</th>
            <th scope="col">Ver Telefonos</th>
        </tr>  
    </thead>
    <tbody class="table-group-divider">
    @foreach($dClientes as $cliente)
    <tr>
        <td>{{ $cliente->id }}</td>
        <td>{{ $cliente->codigoCliente }}</td>
        <td>{{ $cliente->nombreCliente }}</td>
        <td>{{ $cliente->ApellidoCliente }}</td>
        <td>{{ $cliente->ciudadCliente }}</td>
        <td><a href="/cliente/{{$cliente->id}}/edit" class="btn btn-outline-success">Editar</a></td>
        <td><a href="/cliente/{{$cliente->id}}" class="btn btn-outline-danger">Eliminar</a></td>
        <td><a href="/telefono/{{$cliente->id}}" class="btn btn-outline-info">Ver Telefonos</a></td>

    </tr>
    @endforeach
    </tbody>
    </table>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>