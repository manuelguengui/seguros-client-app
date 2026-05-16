@extends('layout.app')
@section('app')
    @include('util.dashboardNav')
    @if ($pagamento_id ?? false)
        <h4 class="text-primary">Editar</h4>
    @else
        <h4 class="text-primary">Actulizar seguro</h4>
    @endif


    <form
        action="{{ ($pagamento_id ?? false) ? route('actualizar_pagamento', $pagamento_id) : route('cadastrar_pagamento', [$seguro->id, $empresa->id]) }}"
        method="POST">
        @if ($pagamento_id ?? false)
            @method('put')
        @endif

        @csrf

        <section class="row">
            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="empresa">Empresa:</label>

                <input type="text" name="empresa" id="empresa" class="form-control shadow-none" value="{{ $empresa->empresa ?? old('empresa') }}"
                    readonly>

                @error('empresa')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="nif">N.I.F:</label>
                <input type="text" name="nif" id="nif" class="form-control shadow-none" value="{{ $empresa->nif ?? old('nif') }}"
                    readonly>

                @error('nif')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" class="form-control shadow-none" value="{{ $empresa->email ?? old('email') }}"
                    readonly>

                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="seguro">seguro:</label>

                <input type="text" name="seguro" id="seguro" class="form-control shadow-none" value="{{ $seguro->seguro ?? old('seguro') }}"
                    readonly>

                @error('seguro')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="data_inicio">Data de início:</label>
                <input type="datetime-local" name="data_inicio" id="data_inicio" class="form-control shadow-none"
                    value="{{ $pagamento ?? old('data_inicio') }}">

                @error('data_inicio')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="data_fim">Data de validade:</label>
                <input type="datetime-local" name="data_fim" id="data_fim" class="form-control shadow-none"
                    value="{{ $pagamento_fim ?? old('data_fim') }}">

                @error('data_fim')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </section>

        <section class="row">
            <div class="col-12 col-1">
                <input type="submit" value="Actualizar seguro" class="btn btn-success">
            </div>
        </section>
    </form>
@endsection
