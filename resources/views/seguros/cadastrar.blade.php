@extends('layout.app')
@section('app')
    @include('seguros.util.SegurosNav')

    @if ($seguro ?? false)
        <h4 class="text-primary">Editar</h4>
    @else
        <h4 class="text-primary">Cadastrar seguro</h4>
    @endif


    <form action="{{ $seguro ?? false ? route('actualizar_seguro', $seguro->id) : route('cadastrar_seguro') }}"
        method="POST">
        @if ($seguro ?? false)
            @method('put')
        @endif

        @csrf

        <section class="row">
            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="seguro">seguro:</label>
                <input type="text" name="seguro" id="seguro" class="form-control shadow-none"
                    value="{{ $seguro->seguro ?? old('seguro') }}">

                @error('seguro')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-1 my-1 my-md-2">
                <label for="valor">Valor:</label>
                <input type="text" name="valor" id="valor" class="form-control shadow-none"
                    value="{{ $seguro->valor ?? old('valor') }}">

                @error('valor')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <section class="row">
                <div class="col-12 col-md-3">
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" id="descricao" cols="30" rows="5" class="form-control shadow-none">{{ $seguro->descricao ?? old('descricao') }}</textarea>
                    @error('descricao')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </section>


            <section class="row">
                <div class="col-12 col-md-1 my-1 my-md-2 ">
                    @if ($seguro ?? false)
                        <input type="submit" value="Actualizar seguro" class="btn btn-success">
                    @else
                        <input type="submit" value="Cadastar" class="btn btn-success">
                    @endif
                </div>
            </section>
    </form>
@endsection
