<x-layouts::app>
    <div>
        <form method="POST" action="{{ route('proveedores.update', $proveedor->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="{{ $proveedor->nombre }}" required>
            <label for="rfc">RFC:</label>
            <input type="text" id="rfc" name="rfc" value="{{ $proveedor->rfc }}" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ $proveedor->email }}" required>
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="{{ $proveedor->direccion }}">
            <button type="submit">Modificar Proveedor</button>
        </form>
    </div>
</x-layouts::app>