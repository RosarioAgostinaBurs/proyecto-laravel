@php
    use Illuminate\Support\Str;
@endphp

<x-layouts.main>
    <x-slot:title>Blog</x-slot:title>

    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="fs-2 text-center pt-5 pb-2">Enterate de todas las noticias</h1>
            <p class="text-start pb-3">En nuestro blog compartimos información, consejos y novedades sobre el sector aéreo, la tecnología aplicada a los vuelos privados y la experiencia de viajar con total autonomía.
                Descubrí cómo la aviación ejecutiva evoluciona para brindar soluciones cada vez más seguras, ágiles y personalizadas.
            </p>
        </div>
    </div>

    @auth
        @if (Auth::user()->rol === 'Admin')
        <div class="mb-4">
            <a href="{{route('blogs.create')}}" class="btn btn-link">Crear una nueva noticia</a>
        </div>
        @endif
    @endauth

    <div class="row pb-5">
        @foreach($blogs as $blog)
        <div class="col-4 card-blog mb-3">
            <div class="card">
                <div class="card-header card-header-blog d-flex align-items-center justify-content-center">
                    <h2 class="fs-5 text-center">{{$blog->titulo}}</h2>
                </div>
                <div class="card-body">
                    <div>
                        @if($blog->cover !== null && \Storage::exists($blog->cover))
                            <img src="{{\Storage::url($blog->cover)}}" alt="{{$blog->cover_description}}" class="img-fluid rounded mb-2"/>
                        @endif
                    </div>
                    <figure>
                    <blockquote class="blockquote">
                        <p>{{ Str::words($blog->contenido, 30, '...') }}</p>
                    </blockquote>
                    <figcaption class="blockquote-footer">
                        <cite class="text-light">{{$blog->autor}}</cite>
                    </figcaption>
                    </figure>
                    <a href="{{route('blogs.show', ['id' => $blog->id])}}" class="btn btn-link">Ver más</a>
                    @auth
                        @if (Auth::user()->rol === 'Admin')
                        <a href="{{route('blogs.edit', ['id' => $blog->id])}}" class="btn btn-warning">Editar</a>
                        <a href="{{route('blogs.delete', ['id' => $blog->id])}}" class="btn btn-danger">Eliminar</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
</x-layouts.main>