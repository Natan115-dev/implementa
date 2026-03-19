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
    <h1>Editar Alumno</h1>

    <form action="/alumno/{{$alumnoE->id}}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
          <div class="col-md-6">
            <label for="id" class="form-label">ID</label>
            <input type="text" class="form-control" name="id" id="id" value="{{$alumnoE->id}}">
        </div>
        <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" value="{{$alumnoE->nombre}}">
        </div>
        <div class="col-md-6">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control" name="apellido" id="apellido" value="{{$alumnoE->apellido}}">
        </div>
         <div class="col-md-6">
            <label for="edad" class="form-label">Edad</label>
            <input type="text" class="form-control"  name="edad" id="edad" value="{{$alumnoE->edad}}">
        </div>
        <div class="col-12">
        <button type="submit" class="btn btn-success mt-3">Guardar Cambios</button>
        </div>
    </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>