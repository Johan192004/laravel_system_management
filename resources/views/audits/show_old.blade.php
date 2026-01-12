<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Antiguos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-4">
        <h1>Datos Antiguos</h1>
        <div class="card">
            <div class="card-body">
                <pre>{{ json_encode($audit->old_values, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('audits.index') }}" class="btn btn-secondary">Regresar</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoA6VKAoI8KjVAP+8iK5D5n5p1zWIS5n3moZ9z5TwFIMqK5" crossorigin="anonymous"></script>
</body>
</html>