<x-layouts.main>
    <x-slot:title>Ingresar a mi cuenta</x-slot:title>

    <h1 class="fs-2 text-center pt-5 pb-4">Ingresar</h1>

    <div class="row justify-content-center pb-5">
        <form action="{{route('auth.login.process')}}" method="post" class="col-8">
            @csrf
            <div class="mb-3">
                <label for="email">Email</label> 
                <input type="email" id="email" name="email" 
                class="form-control @error('email') is-invalid @enderror" value="{{old('email')}}"
                @error('titulo') aria-invalid="true" aria-errormessage="error-titulo" @enderror>
                @error('email')
                    <div class="text-danger" id="error-email">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password">Password</label> 
                <input type="password" id="password" name="password" class="form-control">
                @error('password')
                    <div class="text-danger" id="error-password">{{$message}}</div>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Ingresar</button>
            </div>
        </form>

        <div class="text-center mt-5">
            <a href="{{route('auth.register.show')}}" class="link-light link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">¿Todavía no tenes cuenta? Crea una igresando a este link</a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger mt-3 mb-5">Hay errores en los datos del formulario</div>
    @endif

</x-layouts.main>