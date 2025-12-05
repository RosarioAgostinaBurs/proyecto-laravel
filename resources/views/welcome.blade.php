<x-layouts.main>
    <x-slot:title>Página principal</x-slot:title>

    <section class="row">
        <div class="portada container-fluid d-flex justify-content-center align-items-center">
            <h1 class="fs-1 text-center">Vuelos privados con la máxima seguridad y puntualidad</h1>
        </div>

        <div class="col-12 px-3 pt-5 pb-3">
            <h2 class="fs-3 text-center">Más que un vuelo, una experiencia de servicio ejecutivo</h2>
            <p class="text-center">Nuestra flota está preparada para cubrir vuelos nacionales e internacionales, <em>adaptándose a tus necesidades y horarios.</em></p>
        </div>

        <div class="cards d-flex justify-content-center gap-4">
            <div class="col-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="card-title fs-4 dorado">Puntualidad garantizada</h3>
                        <p class="card-text text-start">Cada vuelo se planifica cuidadosamente para que llegues a tu destino a tiempo, respetando tus horarios y compromisos empresariales.</p>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="card-title fs-4 dorado">Atención personalizada 24/7</h3>
                        <p class="card-text text-start">Nuestro equipo está disponible en todo momento para coordinar detalles, responder consultas y adaptarse a cualquier cambio de última hora.</p>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="card-title fs-4 dorado">Protocolos de seguridad certificados</h3>
                        <p class="card-text text-start">Contamos con estrictos estándares de seguridad y procedimientos certificados para que cada viaje se realice con total confianza y tranquilidad.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 py-3">
            <p class="dorado fw-bold fs-5 text-center">Con Private Air, tu tiempo vale más.</p>
        </div>
    </section>

    <hr>

    <section class="row py-5 d-flex align-items-center">
        <div class="col-6">
            <img src="{{ asset('imagenes/img_nosotros.png') }}" class="img-fluid" alt="Imágen de aviones con fondo de paisajes">
        </div>

        <div class="col-6">
            <h2 class="fs-3">Sobre nosotros</h2>
            <p>En Private Air trabajamos con un compromiso claro: ofrecer un servicio aéreo seguro, eficiente y flexible.
                Contamos con un equipo con amplia trayectoria en la aviación ejecutiva, que coordina cada operación con precisión y profesionalismo. Desde la planificación del vuelo hasta el aterrizaje, acompañamos a nuestros clientes en cada etapa para garantizar un viaje sin contratiempos.
                <strong>Nos destacamos por la atención personalizada, la confidencialidad y la capacidad de respuesta inmediata ante cualquier requerimiento.</strong>
            </p>
        </div>
    </section>

</x-layouts.main>