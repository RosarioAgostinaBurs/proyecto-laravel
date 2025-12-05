<x-layouts.main>
    <x-slot:title>Blog</x-slot:title>

    <h1 class="fs-2 text-center pt-5 pb-2">Eliminar la noticia <em>{{$blog->titulo}}</em></h1>

    <div class="row justify-content-center pb-5">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="fs-5 text-center">{{$blog->titulo}}</h2>
                </div>
                <div class="d-flex justify-content-center">
                    @if($blog->cover !== null && \Storage::exists($blog->cover))
                        <img src="{{\Storage::url($blog->cover)}}" alt="{{$blog->cover_description}}" class="img-fluid mb-2 mt-3 rounded"/>
                    @endif
                </div>
                <div class="card-body">
                    <figure>
                    <blockquote class="blockquote">
                        <p>{{$blog->contenido}}</p>
                    </blockquote>
                    <figcaption class="blockquote-footer">
                        <cite title="Source Title">{{$blog->autor}}</cite>
                        <p class="pt-3">{{$blog->fecha_publicacion}}</p>
                    </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>

        <hr>

    <h2 class="fs-5 text-center">¿Estás seguro de eliminar esta noticia?</h2>
    <form action="{{route('blogs.destroy', ['id' => $blog->id])}}" method="post" class="text-center pb-5 pt-3">
        @csrf
        <button type="submit" class="btn btn-danger">Eliminar noticia</button>
    </form>
    
</x-layouts.main>