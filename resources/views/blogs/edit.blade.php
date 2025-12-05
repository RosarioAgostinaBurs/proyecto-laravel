<x-layouts.main>
    <x-slot:title>Editar noticia</x-slot:title>

    <h1 class="fs-2 text-center pt-5 pb-2">Editar <em>{{$blog->titulo}}</em></h1>

        <form action="{{route('blogs.update', ['id' => $blog->id])}}" method="post" class="mb-5" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="titulo">Titulo</label>
            <input type="text" id="titulo" name="titulo" value="{{old('titulo', $blog->titulo)}}" 
            class="form-control @error('titulo') is-invalid @enderror" 
            @error('titulo') aria-invalid="true" aria-errormessage="error-titulo" @enderror>
            @error('titulo')
                <div class="text-danger" id="error-titulo">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3">
            <p>Imagén actual</p>
            @if($blog->cover && \Storage::exists($blog->cover))
                <img src="{{\Storage::url($blog->cover)}}" alt="{{$blog->cover_description}}" class="img-fluid rounded">
            @else
                No tiene imagen
            @endif
        </div>

        <div class="mb-3">
            <label for="cover">Portada</label>
            <input type="file" id="cover" name="cover" class="form-control @error('cover') is-invalid @enderror" 
            @error('cover') aria-invalid="true" aria-errormessage="error-cover" @enderror>
            @error('cover')
                <div class="text-danger" id="error-cover">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="cover_description">Descripción de la portada</label>
            <input type="text" id="cover_description" name="cover_description" value="{{old('cover_description', $blog->cover_description)}}" class="form-control @error('cover_description') is-invalid @enderror" 
            @error('cover_description') aria-invalid="true" aria-errormessage="error-cover_description" @enderror>
            @error('cover_description')
                <div class="text-danger" id="error-cover_description">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="contenido">Contenido de la noticia</label>
            <textarea id="contenido" name="contenido" 
            class="form-control @error('contenido') is-invalid @enderror" 
            @error('contenido') aria-invalid="true" aria-errormessage="error-contenido" @enderror>{{old('contenido', $blog->contenido)}}</textarea>
            @error('contenido')
                <div class="text-danger" id="error-contenido">{{$message}}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>

    @if($errors->any())
        <div class="alert alert-danger mb-5">Hay errores en los datos del formulario</div>
    @endif

</x-layouts.main>