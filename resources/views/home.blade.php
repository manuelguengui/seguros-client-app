@extends("layouts.app")
@section("app")

<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <title>Plataforma de Seguros</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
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

<!-- 🔥 HERO SLIDER -->
<div id="carouselHero" class="carousel slide carousel-fade" data-bs-ride="carousel">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselHero" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselHero" data-bs-slide-to="1"></button>
  </div>

  <div class="carousel-inner">

    <!-- SLIDE 1 -->
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43"
           class="d-block w-100"
           style="height:520px; object-fit:cover; filter:brightness(60%);">

      <div class="carousel-caption text-start">
        <div class="container">
          <h1 class="fw-bold">Proteção Inteligente para Angola</h1>
          <p class="lead">Soluções de seguro adaptadas à realidade económica e social angolana.</p>
        </div>
      </div>
    </div>

    <!-- SLIDE 2 -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f"
           class="d-block w-100"
           style="height:520px; object-fit:cover; filter:brightness(60%);">

      <div class="carousel-caption text-start">
        <div class="container">
          <h1 class="fw-bold">Gerencie seu seguro com facilidade, confiança e total segurança</h1>
          <p class="lead">Garantimos estabilidade e tranquilidade para si e para os seus.</p>
        </div>
      </div>
    </div>

  </div>

  <!-- CONTROLOS -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselHero" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>

<!-- 📌 SERVIÇOS -->
<section class="py-5">

  <div class="container">

    <div class="text-center mb-5">
      <h2 class="fw-bold">Os Nossos Serviços</h2>
      <p class="text-muted">Soluções completas para proteger o seu património</p>
    </div>

    <!-- SERVIÇO 1 -->
    <div class="card mb-5 border-0 shadow-sm service-card bg-white">
      <div class="row g-0 align-items-center">

        <div class="col-md-5">
          <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40"
               class="img-fluid service-img">
        </div>

        <div class="col-md-7">
          <div class="card-body p-4">
            <h3 class="fw-bold">Verificar Sinistros</h3>

            <p>
              Consulte rapidamente e tenha o controle total,
              Evite multas e riscos desnecessários.
            </p>

            <p>
              A nossa plataforma permite acompanhar o estado do seu sinistro e reportar no tempo certo.
            </p>

            <a href="{{route('sinistros')}}" class="btn btn-dark px-4">
              sinistros
            </a>
          </div>
        </div>

      </div>
    </div>

    <!-- SERVIÇO 2 -->
    <div class="card mb-5 border-0 shadow-sm service-card bg-white">
      <div class="row g-0 align-items-center flex-md-row-reverse">

        <div class="col-md-5">
          <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85"
               class="img-fluid service-img">
        </div>

        <div class="col-md-7">
          <div class="card-body p-4">
            <h3 class="fw-bold">Consultar Apólice</h3>

            <p>
              Tenha acesso completo aos detalhes do seu contrato de seguro,
              coberturas incluídas e condições gerais.
            </p>

            <p>
              Transparência e controlo total da sua proteção financeira.
            </p>

            <a href="{{ route('apolice') }}" class="btn btn-dark px-4">
              Consultar Apólice
            </a>
          </div>
        </div>

      </div>
    </div>

    <!-- SERVIÇO 3 -->
    <div class="card mb-5 border-0 shadow-sm service-card bg-white">
      <div class="row g-0 align-items-center">

        <div class="col-md-5">
          <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216"
               class="img-fluid service-img">
        </div>

        <div class="col-md-7">
          <div class="card-body p-4">
            <h3 class="fw-bold">Renovar Seguro</h3>

            <p>
              Renove o seu seguro de forma rápida e segura, sem complicações.
            </p>

            <p>
              Processo simples e confirmação imediata.
            </p>

            <a href="{{route("seguro")}}" class="btn btn-dark px-4">
              Renovar Seguro
            </a>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

@endsection