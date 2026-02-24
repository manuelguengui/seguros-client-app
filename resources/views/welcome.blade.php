@extends('layout.app')
@section('content')
 <div id="carouselExampleDark" 
     class="carousel carousel-dark slide" 
     data-bs-ride="carousel">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    
    <div class="carousel-item active" data-bs-interval="4000">
      <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=1920"
           class="d-block w-100" 
           style="height: 85vh; object-fit: cover;"
           alt="Formação">
      <div class="carousel-caption d-none d-md-block">
        <h5>Formação Profissional de Qualidade</h5>
        <p>Prepare-se para o mercado de trabalho</p>
      </div>
    </div>

    <div class="carousel-item" data-bs-interval="4000">
      <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1920"
           class="d-block w-100"
           style="height: 85vh; object-fit: cover;"
           alt="Professores">
      <div class="carousel-caption d-none d-md-block">
        <h5>Professores Qualificados</h5>
        <p>Equipe experiente e certificada</p>
      </div>
    </div>

    <div class="carousel-item" data-bs-interval="4000">
      <img src="https://images.unsplash.com/photo-1584697964403-1d4e7e1c3c76?q=80&w=1920"
           class="d-block w-100"
           style="height: 85vh; object-fit: cover;"
           alt="Matrículas">
      <div class="carousel-caption d-none d-md-block">
        <h5>Matrículas Abertas</h5>
        <p>Invista no seu futuro hoje mesmo</p>
      </div>
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>
@endsection
