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
    <h1>Eliminar Cliente</h1>

    <form action="/cliente/{{$clienteE->id}}" method="POST">
            @csrf
            @method('DELETE')
        <div class="input-group mb-3">
            <span class="input-group-text">Código Cliente</span>
            <input type="text" class="form-control" placeholder="Código Cliente" name="codigoCliente" id="codigoCliente" value="{{$clienteE->codigoCliente}}" readonly>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text">Nombre Cliente</span>
            <input type="text" class="form-control" placeholder="Nombre Cliente" name="nombreCliente" id="nombreCliente" value="{{$clienteE->nombreCliente}}" readonly>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text">Apellido Cliente</span>
            <input type="text" class="form-control" placeholder="Apellido Cliente" name="apellidoCliente" id="apellidoCliente" value="{{$clienteE->ApellidoCliente}}" readonly>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text">Ciudad Cliente</span>
            <input type="text" class="form-control" placeholder="Ciudad Cliente" name="ciudadCliente" id="ciudadCliente" value="{{$clienteE->ciudadCliente}}" readonly>
        </div>

        <button type="submit" class="btn btn-danger">Eliminar Cliente</button>
    </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>