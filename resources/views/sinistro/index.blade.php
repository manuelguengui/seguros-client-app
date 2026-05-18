@extends('layouts.app')
@section('app')
    @include('sinistro.util.navbar')

    <div class="container mt-5">

        <!-- Título -->
        <div class="mb-4">
            <h2 class="fw-bold">Gestão de Sinistros</h2>
            <p class="text-muted">Acompanhe o estado do seu sinistro</p>
        </div>

        <!-- Card Principal -->
        {{-- <div class="card shadow">
            <div class="card-body">

                <!-- Número -->
                <h5 class="mb-3">Sinistro Nº SIN-2026-001</h5>

                <!-- Estado -->
                <span class="badge bg-warning text-dark mb-3">Em análise</span>

                <!-- Informações -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Tipo de Sinistro:</strong>
                        <p>Incêndio elétrico</p>
                    </div>

                    <div class="col-md-6">
                        <strong>Data de Ocorrência:</strong>
                        <p>10/04/2026</p>
                    </div>

                    <div class="col-md-6">
                        <strong>Data de Reporte:</strong>
                        <p>11/04/2026</p>
                    </div>
                </div>

                <!-- Descrição -->
                <div class="mb-3">
                    <strong>Descrição:</strong>
                    <p>Curto-circuito causado por falha elétrica no sistema interno do supermercado.</p>
                </div>

                <!-- Upload de Imagens -->
                <div class="mb-3">
                    <strong>Enviar Provas:</strong>
                    <input type="file" class="form-control">
                </div>

                <!-- Progresso -->
                <div class="mb-4">
                    <strong>Progresso:</strong>
                    <div class="progress mt-2">
                        <div class="progress-bar" style="width: 50%;">Em análise</div>
                    </div>
                </div>

            </div>
        </div> --}}



        <!-- Histórico -->
        <div class="card shadow mt-4">
            <div class="card-body">
                <h5>Histórico de Sinistros</h5>
                <table class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Sinistro</th>
                            <th>Estado</th>
                            <th>Data</th>
                            <th>Acção</th>
                        </tr>
                    </thead>
                    <tbody>


                        {{-- {{dd(session("empresa"))}} --}}
                        @foreach ($sinistros as $sinistro)
                            {{-- @foreach (session('empresa')->sinistros as $sinistro) --}}
                            <tr>
                                <td>SIN-2026-001</td>
                                <td>{{ $sinistro->sinistro }}</td>
                                <td>
                                    @if ($sinistro->status == 2)
                                        <span class="badge bg-success">Aceite</span>
                                    @elseif ($sinistro->status == 1)
                                        <span class="badge bg-warning">Em analise</span>
                                    @else
                                        <span class="badge bg-danger">Regeitado</span>
                                    @endif
                                </td>


                                <td>{{ $sinistro->data }}</td>

                                <td><a href="{{ route('sinistro_detalhe', $sinistro->id) }}"
                                        class="text-decoration-none">Ver detalhes</a></td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>
        </div>


        <!-- Apoio ao Cliente -->
        <div class="card shadow mt-4">
            <form action="{{ route('mensagem') }}" method="POST">
                @csrf
                
                <div class="card-body">
                    <h5>Apoio ao Cliente</h5>
                    <div class="form-group col-md-3">
                        <label for="assunto">Asunto:</label>
                        <input type="text" name="assunto" class="form-control shadow-none">
                    </div>


                    <div class="form-group">
                        <label for="mensagem">Mensagem</label>
                        <textarea class="form-control shadow-none mb-3" name="mensagem" placeholder="Escreva sua mensagem..."></textarea>

                    </div>
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
            </form>
        </div>

    </div>
@endsection
