<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto</title>
</head>
<body>
    <h1>Editar producto</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products_ig.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div>
            <label for="price">Precio</label>
            <input type="number" name="price" id="price" step="0.01" min="0.01" value="{{ old('price', $product->price) }}" required>
        </div>
        <div>
            <label for="stock">Stock</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required>
        </div>
        <button type="submit">Actualizar</button>
        <a href="{{ route('products_ig.index') }}">Volver</a>
    </form>
</body>
</html>
