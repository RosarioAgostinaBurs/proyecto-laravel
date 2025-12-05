<x-layouts.main>
    <x-slot:title>Destinos</x-slot:title>

    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="fs-2 text-center pt-5 pb-2">Elegí tu destino, nosotros nos encargamos del resto</h1>
            <p class="text-start pb-3"><strong>Operamos en los principales aeropuertos del país y la región, ofreciendo vuelos a medida para viajes corporativos, eventos o traslados urgentes.</strong>
                Algunos de nuestros destinos frecuentes incluyen: Buenos Aires, Córdoba, Mendoza, Bariloche, Punta del Este, Asunción y Montevideo.
                También podés solicitar rutas personalizadas y disponibilidad inmediata según tus necesidades operativas o de agenda.
            </p>
        </div>
    </div>

    <table class="table table-striped table-bordered mb-5">
        <thead>
            <tr>
                <th>Origen</th>
                <th>Destino</th>
                <th>Duración del vuelo</th>
                <th>Precio</th>
                <th>Aeropuerto de salida</th>
                <th>Aeropuerto de llegada</th>
                <th>Modelo de avión</th>
                <th>Capacidad máxima</th>
            </tr>
        </thead>
        <tbody>
            @foreach($destinos as $destino)
            <tr>
                <td>{{$destino->origen}}</td>
                <td>{{$destino->destino}}</td>
                <td>{{$destino->duracion}}</td>
                <td>U$S{{$destino->precio}}</td>
                <td>{{$destino->aeropuerto_salida}}</td>
                <td>{{$destino->aeropuerto_llegada}}</td>
                <td>{{$destino->avion->modelo}}</td>
                <td>{{$destino->avion->capacidad}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.main>