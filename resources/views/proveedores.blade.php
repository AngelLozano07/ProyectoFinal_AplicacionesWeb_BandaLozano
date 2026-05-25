<x-layouts::app>

    <div>
        <form method="POST" action="{{ route('proveedores.store') }}" enctype="multipart/form-data">
            @csrf
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" required>
            <label for="rfc">RFC:</label>
            <input type="text" name="rfc" required>
            <label for="email">Email:</label>
            <input type="email" name="email" required>
            <label for="direccion">Dirección:</label>
            <input type="text" name="direccion">
            <button type="submit">Agregar Proveedor</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>RFC</th>
                <th>Email</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->rfc }}</td>
                    <td>{{ $proveedor->email }}</td>
                    <td>{{ $proveedor->direccion }}</td>
                    <td>
                        <a href="{{ route('proveedores.show', $proveedor->id) }}">Modificar</a>
                        <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Estás seguro de que deseas eliminar este proveedor?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-layouts::app>