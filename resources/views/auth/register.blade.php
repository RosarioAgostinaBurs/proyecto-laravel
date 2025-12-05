<x-layouts.main>
    <x-slot:title>Registro</x-slot:title>

    <h1 class="fs-2 text-center pt-5 pb-4">Crear cuenta</h1>

    <div class="row justify-content-center pb-5">
        <form action="{{route('auth.register.process')}}" method="post" class="col-8">
            @csrf
            <div class="mb-3">
                <label for="name">Nombre</label> 
                <input type="text" id="name" name="name" 
                class="form-control @error('name') is-invalid @enderror" value="{{old('name')}}"
                @error('name') aria-invalid="true" aria-errormessage="error-name" @enderror>
                @error('name')
                    <div class="text-danger" id="error-name">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email">Email</label> 
                <input type="email" id="email" name="email" 
                class="form-control @error('email') is-invalid @enderror" value="{{old('email')}}"
                @error('email') aria-invalid="true" aria-errormessage="error-email" @enderror>
                @error('email')
                    <div class="text-danger" id="error-email">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password">Contraseña</label> 
                <input type="password" id="password" name="password" class="form-control">
                @error('password')
                    <div class="text-danger" id="error-password">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="rol" class="form-label">Rol</label>
                <select name="rol" id="rol" class="form-select">
                    <option value="">Seleccioná un rol</option>
                    <option value="Admin" {{old('rol') == 'Admin' ? 'selected' : ''}}>Administrador</option>
                    <option value="Usuario" {{old('rol') == 'Usuario' ? 'selected' : ''}}>Usuario</option>
                </select>
                @error('rol')
                    <div class="text-danger" id="error-rol">{{$message}}</div>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Crear</button>
            </div>
        </form>

        <div class="text-center mt-5">
            <a href="{{route('auth.login.show')}}" class="link-light link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">¿Ya tenes una cuenta? Ingresa a este link</a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger mt-3 mb-5">Hay errores en los datos del formulario</div>
    @endif

</x-layouts.main>