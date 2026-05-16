<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/mg.style.css') }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }}</title>
</head>

<body style="overflow: hidden;">
    @auth
        <header class="">
            <nav class="container-fluid navbar navbar-dark bg-dark">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ route('dashboard') }}">
                        <img src="{{ asset('logotipo.webp') }}" alt="logo" width="80">
                    </a>

                    <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>


                    @include('layout.navbar.mobileNavbar')
                    <ul class="navbar navbar-expand d-none d-md-block">
                        @include('layout.util.sair')
                    </ul>

                </div>



            </nav>


        </header>
    @endauth


    <section class="container-fluid pb-5 pb-md-1">
        <div class="row">


            <div class="col pb-5 pb-md-3" style="height: 100vh; overflow-y: auto;">
                @yield('app')
            </div>

            @auth
                @include('layout.navbar.desktopNavbar')
            @endauth

        </div>
    </section>
    <script src="{{ asset('asset/js/chart.js') }}" defer></script>
    <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('asset/js/bootstrap.min.js') }}" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
    </script>

    @error('error')
        <script>
            window.onload = function() {
                alert(" ❌ Error : ) \n  {{ $message }}");
            }
        </script>
    @enderror

    @if (session()->has('success'))
        <script>
            window.onload = function() {
                alert(" Successo ✔ : \n  {{ session('success') }}");
            }
        </script>
    @endif

</body>

</html>
