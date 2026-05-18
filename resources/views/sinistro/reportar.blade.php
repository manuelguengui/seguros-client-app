@extends('layouts.app')
@section('app')
    @include('sinistro.util.navbar')

    <section class="container">
        <form action="{{route('reportar_sisnistro')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <section class="row">
                <div class="col-12 col-md-4 my-1 my-md-2">
                    <div class="form-group">
                        <label for="sinistro">Sinistro</label>
                        <input type="text" name="sinistro" id="sinistro" class="form-control shadow-none">
                        @error('sinistro')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-md-4 my-1 my-md-2">
                    <div class="form-group">
                        <label for="data">Data da ocorrência</label>
                        <input type="date" name="data" id="data" class="form-control shadow-none">
                        @error('data')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-md-4 my-1 my-md-2">
                    <div class="form-group">
                        <label for="imagens">Imagens</label>
                        <input type="file" name="imagens[]" multiple id="imagens" class="form-control shadow-none"
                            accept="image/*">
                        @error('imagens[]')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-md-4 my-1 my-md-2">
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea name="descricao" id="descricao" class="form-control shadow-none" cols="30" rows="5"></textarea>
                        @error('descricao')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <section>
                    <input type="submit" value="Enviar" class="btn btn-primary">
                </section>




            </section>
        </form>
    </section>
@endsection
