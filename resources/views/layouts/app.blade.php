<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
    <title>Document</title>
    <style>
        /* Estilos customizados para um toque premium */
        .navbar {
            backdrop-filter: blur(10px);
            /* background-color: rgba(255, 255, 255, 0.9) !important; */
            transition: all 0.3s ease;
        }

        .nav-link {
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.2s ease-in-out;
            position: relative;
        }

        /* Efeito de hover nos links que não estão ativos */
        .nav-link:not(.active):hover {
            color: #0d6efd !important;
            transform: translateY(-1px);
        }

        .navbar-brand img {
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .btn-login {
            box-shadow: 0 4px 14px 0 rgba(13, 110, 253, 0.3);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
            transform: translateY(-2px);
        }

        .user-avatar {
            transition: border-color 0.3s ease;
            cursor: pointer;
        }

        .user-avatar:hover {
            border-color: #0d6efd !important;
        }

    /* 🌫️ FUNDO PROFISSIONAL (cinza + branco suave) */
    body {
      background: linear-gradient(180deg, #f5f7fa 0%, #ffffff 100%);
    }

    /* HERO */
    .carousel-caption {
      bottom: 25%;
    }

    /* CARDS */
    .service-card {
      border-radius: 12px;
      transition: all 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }

    .service-img {
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .service-card:hover .service-img {
      transform: scale(1.05);
    }

    /* BOTÕES */
    .btn-dark {
      background-color: #2c3e50;
      border: none;
    }

    .btn-dark:hover {
      background-color: #1a252f;
    }

    /* TEXTO MAIS PROFISSIONAL */
    h1, h2, h3 {
      color: #2c3e50;
    }
  </style>
</head>

<body>
    
    @include('layouts.navbar.login')
    {{-- <section class="container-fluid"> --}}
        @include('layouts.navbar.app')
        <div style="margin-top:70px;"> </div>
        @yield('app')
    {{-- </section> --}}

    <div style="margin-top:70px;"> </div>
    <footer class="bg-primary text-white text-center py-4 fixed-bottom">
        © 2026 Global Seguro - Compromisso com Angola
    </footer>

    <script src="{{ asset('asset/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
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

<body>
