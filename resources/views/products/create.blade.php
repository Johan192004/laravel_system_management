<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
</head>
<body>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container">
            <h2 class="center-align">Crear Nuevo Producto</h2>
            <div class="row">
                <div class="input-field col s12">
                    <input type="text" id="name" name="name" required>
                    <label for="name">Nombre del Producto</label>
                </div>
                <div class="input-field col s12">
                    <textarea id="description" name="description" class="materialize-textarea" required></textarea>
                    <label for="description">Descripción</label>
                </div>
                <div class="input-field col s12">
                    <input type="number" step="0.01" id="price" name="price" required>
                    <label for="price">Precio</label>
                </div>
                <div class="file-field input-field col s12">
                    <div class="btn">
                        <span>Imagen</span>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Sube una imagen del producto">
                    </div>
                </div>
                <div class="col s12 center-align">
                    <button type="submit" class="btn waves-effect waves-light">Crear Producto</button>
                </div>
            </div>
        </div>
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>