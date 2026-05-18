@extends('layouts.app')
@section('app')
  @foreach ($pagamentos as $pagamento)
      <div class="container my-5">
    <!-- Vigência -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-info text-white fw-semibold">
        Vigência
      </div>
      <div class="card-body row">
        <div class="col-md-5">
          <label class="form-label text-muted">Início</label>
          <div class="fw-semibold">01/01/2026</div>
        </div>
        <div class="col-md-5">
          <label class="form-label text-muted">Fim</label>
          <div class="fw-semibold">31/12/2026</div>
        </div>
        <div class="col">
          <label class="form-label text-muted">Stados</label>
          @if ($pagamento->fim_data_seguro && \Carbon\Carbon::parse($pagamento->fim_data_seguro)->isFuture())
            <span class="badge bg-success">Válido</span>
          @else
            <span class="badge bg-danger">Vencido</span>
          @endif
        </div>
      </div>
    </div>
  @endforeach




    <form action="{{ route('agendar') }}" method="POST">
      @method('put')
      @csrf

      <!-- Card Principal -->
      <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white fw-bold"> Agendamento de Renovação </div>
        <div class="card-body"> <!-- Dados do Usuário -->
          <div class="mb-4">
            <h5 class="text-primary fw-bold">Dados do Usuário</h5>
            <div class="row">
              <div class="col-md-6 mb-3"> <label class="form-label">Nome Completo</label>
                <input type="text" class="form-control shadow-none" placeholder="Digite o nome" name="nome">
                @error('nome')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
              <div class="col-md-6 mb-3">
                <rótulo <div class="form-label">Número do Seguro</label>
                  <input type="text"class="form-control shadow-none" placeholder="Digite o número"
                    value="{{ session('empresa')->apolice_id ?? '' }}" readonly>
              </div>
            </div>
          </div> <!-- Escolha de Data -->
          <div class="mb-4">
            <h5 class="text-primary fw-bold">Datas Disponíveis</h5>

            {{-- <div class="btn-group" role="group" aria-label="Basic radio toggle button group"> --}}
            <div>
              @error('agendamento')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>

            @forelse ($agendamentos as $key =>$agendamento)
              <input type="radio" class="btn-check" name="agendamento" id="{{ $key }}" autocomplete="off"
                value="{{ $agendamento->id }}">
              <label class="btn btn-outline-primary shadow-none"
                for="{{ $key }}">{{ $agendamento->data }}</label>
            @empty


              <div class="col-12 text-center"><strong>Sem Agendamentos</strong></div>
            @endforelse
            {{-- </div> <!-- Escolha de Hora --> --}}
          </div>
          <div class="text-end"> <button class="btn btn-primary px-4"> Confirmar Agendamento </button> </div>
        </div>
      </div>
  </div>
  </form>
@endsection
