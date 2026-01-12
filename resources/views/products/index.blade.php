<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
</head>
<body>
    <div class="container">
        <h1 class="center-align">Productos</h1>
        <a href="{{ route('products.create') }}" class="btn waves-effect waves-light">Crear Producto</a>
        <div class="row">
            @foreach ($products as $product)
                <div class="col s12 m6">
                    <div class="card">
                        <div class="card-image">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}">
                            @else
                                <img src="https://via.placeholder.com/300x200?text=Sin+imagen" alt="Sin imagen">
                            @endif
                        </div>
                        <div class="card-content">
                            <span class="card-title">{{ $product->name }}</span>
                            <p>{{ $product->description }}</p>
                            <p><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>