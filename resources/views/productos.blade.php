<x-layouts::app>

    <div>
        <form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
            @csrf
            <label for="nombre">Clave:</label>
            <input type="text" name="clave" required>
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" required>
            <label for="ciudad">Cantidad:</label>
            <input type="text" name="cantidad" required>
            <label for="pais">Categoria:</label>
            <input type="text" name="categoria" required>
            <label for="direccion">Proveedor:</label>
            <input type="text" name="proveedor">
            <label for="imagenes">Imágen:</label>
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/jpg">
            <button type="submit">Agregar Producto</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Clave</th>
                <th>Nombre</th>
                <th>Cantidad</th>
                <th>Categoria</th>
                <th>Proveedor</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->clave }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->cantidad }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td>{{ $producto->proveedor }}</td>
                    <td>
                        @foreach ($producto->imagen as $imagen)
                            <img src="{{ asset('storage/' . $imagen) }}" width="120">
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('productos.show', $producto->id) }}">Modificar</a>
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-layouts::app>