@extends('layouts.app')
@section('app')
  @include('sinistro.util.navbar')

  <section class="container">
    <h4>Sinistro</h4>
    <h6>{{ $sinistro->sinistro }}</h6>
    <span>Data: {{ $sinistro->data }}</span> <br>
    <p>Estado:


      @if ($sinistro->status == 3)
        <span class="badge bg-success">{{ config('Util.SINISTRO_STATUS.3') }}</span>
      @elseif ($sinistro->status == 2)
        <span class="badge bg-warning">{{ config('Util.SINISTRO_STATUS.2') }}</span>
      @else
        <span class="badge bg-danger">{{ config('Util.SINISTRO_STATUS.1') }}</span>
      @endif
    </p>

    <section class="row">



      @forelse ($sinistro->sinistro_imagens as $imagem)
        <div class="col-6 col-md-4 col-lg-4">
          <img src="{{ asset('sinistro/' . $imagem->imagem) }}" alt="{{ $imagem->imagem }}" class="img-fluid img-thumbnail">
        </div>
      @empty
        <div class="col-12 text-center">
          <strong class="text-dark">Sem imagens reportadas</strong>
        </div>
      @endforelse


    </section>
  </section>
@endsection
