<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? '' }} :: Private Air</title>
    <link rel="stylesheet" href="<?= url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= url('css/styles.css') ?>">
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Private Air</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <x-nav-link route='home'>Home</x-nav-link>
                    </li>
                    <li class="nav-item">
                        <x-nav-link route='destinos'>Destinos</x-nav-link>
                    </li>
                    <li class="nav-item">
                        <x-nav-link route='blogs.index'>Blog</x-nav-link>
                    </li>
                    @auth
                        @if (Auth::user()->rol === 'Admin')
                            <li class="nav-item">
                                <x-nav-link route='users.index'>Usuarios</x-nav-link>
                            </li>
                        @endif
                    @endauth

                    @auth
                    <li class="nav-item">
                        <form action="{{route('auth.logout')}}" method="post">
                            @csrf
                            <button type="submit" class="nav-link">{{auth()->user()->email}} (Cerrar sesión)</button>
                        </form>
                    </li>
                    @else
                    <li class="nav-item">
                        <x-nav-link route='auth.login.show'>Ingresar</x-nav-link>
                    </li>
                    @endauth
                </ul>
                </div>
            </div>
        </nav>

        <main class="container">
            @if(session()->has('feedback.message'))
                <div class="alert alert-{{session()->get('feedback.type', 'success')}}">{{session()->get('feedback.message')}}</div>
            @endif

            {{ $slot }}
        </main>

        <footer>
            <p>Da Vinci 2025</p>
        </footer>
    </div>

    <script src="{{url('js/bootstrap.bundle.min.js')}}"></script>
</body>

</html>