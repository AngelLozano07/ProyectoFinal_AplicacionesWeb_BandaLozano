<x-layouts::app>

    <div>
        <form method="POST" action="{{ route('clientes.store') }}" enctype="multipart/form-data">
            @csrf
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" required>
            <label for="ciudad">Email:</label>
            <input type="email" name="email" required>
            <label for="pais">Dirección:</label>
            <input type="text" name="direccion">
            <label for="direccion">RFC:</label>
            <input type="text" name="rfc" required>
            <button type="submit">Agregar Destino</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Dirección</th>
                <th>RFC</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>{{ $cliente->direccion }}</td>
                    <td>{{ $cliente->rfc }}</td>
                    <td>
                        <a href="{{ route('clientes.show', $cliente->id) }}">Modificar</a>
                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Estás seguro de que deseas eliminar este cliente?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-layouts::app>