<x-layouts.main>
    <x-slot:title>Perfil de usuario</x-slot:title>

    <div class="text-center">
        <h1 class="fs-2 text-center pt-5 pb-2">Perfil de {{$user->name}}</h1>
        <p class="text-gray-500 fst-italic">{{$user->email}}</p>

        <div class="pb-4">
            <p><strong>Rol: </strong>{{$user->rol}} <strong>Usuario Nº: </strong>{{$user->id}}</p>
        </div>
    </div>

    <h2 class="font-semibold mb-4 text-center">Compras realizadas</h2>
    <div class="row pb-5">
        @forelse($user->destinos as $destino)
            <div class="col-4 card-user mb-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <p class="card-title h5">{{$destino->origen}} -> <strong>{{$destino->destino}}</strong></p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Duracion:</strong> {{$destino->duracion}}</li>
                        <li class="list-group-item"><strong>Precio:</strong> {{$destino->precio}}</li>
                        <li class="list-group-item"><strong>Aeropuerto de salida:</strong> {{$destino->aeropuerto_salida}}</li>
                        <li class="list-group-item"><strong>Aeropuerto de llegada:</strong> {{$destino->aeropuerto_llegada}}</li>
                        <li class="list-group-item"><strong>Avión asignado:</strong> {{$destino->avion->modelo}}</li>
                        <li class="list-group-item"><strong>Fabricante:</strong> {{$destino->avion->fabricante}}</li>
                        <li class="list-group-item"><strong>Capacidad:</strong> {{$destino->avion->capacidad}}</li>
                    </ul>
                </div>
            </div>
        @empty
            <div class="py-5 text-center">
                <em class="text-white">No hay compras realizadas.</em>
            </div>
        @endforelse
    </div>
    
</x-layouts.main>