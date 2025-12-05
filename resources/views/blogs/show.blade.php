<x-layouts.main>
    <x-slot:title>Blog</x-slot:title>

    <h1 class="fs-2 text-center pt-5 pb-4">{{$blog->titulo}}</h1>

    <div class="row justify-content-center pb-5">
        <div class="col-8">
            <div class="card">
                <div>
                    @if($blog->cover !== null && \Storage::exists($blog->cover))
                        <img src="{{\Storage::url($blog->cover)}}" alt="{{$blog->cover_description}}" class="img-fluid card-img-top"/>
                    @endif
                </div>
                <div class="card-body">
                    <figure>
                    <blockquote class="blockquote">
                        <p>{{$blog->contenido}}</p>
                    </blockquote>
                    <figcaption class="blockquote-footer">
                        <cite class="text-light">{{$blog->autor}}</cite>
                        <p class="pt-3">{{$blog->fecha_publicacion}}</p>
                    </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>
    
</x-layouts.main>