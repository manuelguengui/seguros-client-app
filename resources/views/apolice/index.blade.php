@extends("layouts.app")
    @section("app")


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Consultar Apólice</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="bg-light">

<div class="container my-5">

    <!-- Título -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Consultar Apólice</h2>
        <a href="{{route('imprimir')}}" target="_blank" class="btn btn-primary shadow-none">Baixar PDF</a>
    </div>

    <!-- Dados principais -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-semibold">
            Informações Gerais
        </div>
        <div class="card-body row">
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted">Número da Apólice</label>
                <div class="fw-semibold">{{session("empresa")->apolice_id}}</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted">Seguradora</label>
                <div class="fw-semibold">Seguros Angola SA</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted">Segurado</label>
                <div class="fw-semibold">{{session("empresa")->empresa}}</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label text-muted">Localização</label>
                <div class="fw-semibold">Luanda, Angola</div>
            </div>
        </div>
    </div>

    <!-- Coberturas -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white fw-semibold">
            Coberturas
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
               

                @forelse ($coberturas as $cobertura)
                    <li class="list-group-item d-flex justify-content-between">
                    {{$cobertura->cobertura}}
                    <span class="badge bg-success">Ativo</span>
                </li>
                @empty
                    <li class="alert alert-warning">Sem coberturas</li>
                @endforelse
                
               
            </ul>
        </div>
    </div>

    <!-- Capitais Segurados -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white fw-semibold">
            Capitais Segurados
        </div>
        <div class="card-body row text-center">
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3">
                    <div class="text-muted">Edifício</div>
                    <div class="fw-bold fs-5">{{ number_format(($equipamento->edificio??0) ?? 0, 2, ',', '.') }} Kz</div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3">
                    <div class="text-muted">Equipamentos</div>
                    <div class="fw-bold fs-5">{{ number_format(($equipamento->equipamento??0) ?? 0, 2, ',', '.') }} Kz</div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3">
                    <div class="text-muted">Mercadorias</div>
                    <div class="fw-bold fs-5">{{ number_format(($equipamento->mercadoria??0) ?? 0, 2, ',', '.') }} Kz</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagamento -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning fw-semibold">
            Prêmio e Pagamento
        </div>
        <div class="card-body row">
            <div class="col-md-4 mb-3">
                <label class="form-label text-muted">Valor a Pagar</label>
                <div class="fw-semibold">{{ number_format(($apolice->valor??0) ?? 0, 2, ',', '.') }} Kz</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label text-muted">Forma de Pagamento</label>
                <div class="fw-semibold">{{ $apolice->forma_pagamento??"" }}</div>
            </div>
            <div class="col-md-4 mb-3">
                {{-- <label class="form-label text-muted">Estado</label>
                @if ($apolice->status)
                    <span class="badge bg-success">Pago</span>
                @else
                    <span class="badge bg-danger">Pendente</span>
                @endif --}}
            </div>
        </div>
    </div>

    

    

</div>

</body>
</html>


    @endsection