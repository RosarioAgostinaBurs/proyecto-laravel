<x-layouts.main>
    <x-slot:title>Usuarios</x-slot:title>

    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="fs-2 text-center pt-5 pb-2">Usuarios registrados</h1>
        </div>
    </div>

    <table class="table table-striped table-bordered mb-5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Ver detalle</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
            <tr>
                <td>{{$usuario->id}}</td>
                <td>{{$usuario->name}}</td>
                <td>{{$usuario->email}}</td>
                <td>{{$usuario->rol}}</td>
                <!--<td>
                    @forelse($usuario->destinos as $destino)
                        <span class="badge bg-secondary">{{$destino->destino}}</span>
                    @empty
                        <em>No tiene destinos comprados.</em>
                    @endforelse
                </td>-->
                <td>
                    <a href="{{route('users.show', ['id' => $usuario->id])}}" class="btn btn-link">Ver detalle</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.main>