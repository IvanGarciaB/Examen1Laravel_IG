<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle producto</title>
</head>
<body>
    <h1>Detalle del producto</h1>

    <p><strong>Nombre:</strong> {{ $product->name }}</p>
    <p><strong>Precio:</strong> {{ number_format($product->price, 2) }}</p>
    <p><strong>Stock:</strong> {{ $product->stock }}</p>

    <a href="{{ route('products_ig.edit', $product) }}">Editar</a>
    <a href="{{ route('products_ig.index') }}">Volver</a>
</body>
</html>
