@extends('layout.app')
@section('app')
    @include('seguros.util.SegurosNav')

    @if ($cobertura ?? false)
        <h4 class="text-primary">Editar</h4>
    @else
        <h4 class="text-primary">Cadastrar cobertura</h4>
    @endif


    <form action="{{ $cobertura ?? false ? route('actualizar_cobertura', $cobertura->id) : route('cadastrar_cobertura') }}"
        method="POST">
        @if ($cobertura ?? false)
            @method('put')
        @endif

        @csrf

        <section class="row">
            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="cobertura">Cobertura:</label>
                <input type="text" name="cobertura" id="cobertura" class="form-control shadow-none"
                    value="{{ $cobertura->cobertura ?? old('cobertura') }}">

                @error('cobertura')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-1 my-1 my-md-2">
                <label for="valor">Valor:</label>
                <input type="text" name="valor" id="valor" class="form-control shadow-none"
                    value="{{ $cobertura->valor ?? old('valor') }}">

                @error('valor')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <section class="row">
                <div class="col-12 col-md-3">
                    <label for="descricao">Descrição:</label>
                    <textarea name="descricao" id="descricao" cols="30" rows="5" class="form-control shadow-none">{{ $cobertura->descricao ?? old('descricao') }}</textarea>
                    @error('descricao')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </section>


            <section class="row">
                <div class="col-12 col-md-1 my-1 my-md-2 ">
                    @if ($cobertura ?? false)
                        <input type="submit" value="Actualizar cobertura" class="btn btn-success">
                    @else
                        <input type="submit" value="Cadastar" class="btn btn-success">
                    @endif
                </div>
            </section>
    </form>
@endsection
