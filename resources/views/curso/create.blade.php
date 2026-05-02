@extends('layout.app')

@section('app')
    @include('curso.util.cursoNav')

    @if(isset($curso->id))
        <h3 class="my-2 text-center text-md-start text-primary">Atualizar curso</h3>
    @else
         <h3 class="my-2 text-center text-md-start text-primary">Cadastrar novo curso</h3>
    @endif

    <form action="{{ isset($curso) ? route('curso.update', $curso->id) : route('curso.store') }}" method="POST" enctype="multipart/form-data">
        @method(isset($curso) ? 'PUT' : 'POST')

        @csrf
    <section class="px-3 mt-4">
        <section class="container-fluid px-0">

        <section class="row justify-content-center px-0">
            <div class="col-10 col-md-4">
                @include('layout.util.message')
            </div>
        </section>


        <section class="row mt-2 px-0">
            <div class="px-0 col-12 mx-md-2 col-md-3 col-lg-3 col-xl-3">
                <label for="curso">Curso</label>
                <input type="text" class="form-control" id="curso" name="curso" placeholder="Digite o curso" value="{{$curso->curso??old('curso')}}">
                @error('curso')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="px-0 col-12 mx-md-2 col-md-3 col-lg-3 col-xl-3">
                <label for="inscricao">Inscrição</label>
                <input type="text" class="form-control" id="inscricao" name="inscricao"
                    placeholder="Digite o valor da inscrição" value="{{$curso->inscricao??old('inscricao')}}">
                @error('inscricao')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="px-0 col-12 mx-md-2 col-md-3 col-lg-3 col-xl-3">
                <label for="mensalidade">Mensalidade</label>
                <input type="text" class="form-control" id="mensalidade" name="mensalidade"
                    placeholder="Digite o valor da mensalidade" value="{{$curso->mensalidade??old('mensalidade')}}">
                @error('mensalidade')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </section>


        <section class="row mt-2 px-0">
            <div class="px-0 col-12 mx-md-2 col-md-3 col-lg-3 col-xl-3">
                <label for="duracao">Duração</label>
                <input type="text" class="form-control" id="duracao" name="duracao"
                    placeholder="Escreva a duração do curso" value="{{$curso->duracao??old('duracao')}}">
                @error('duracao')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="px-0 col-12 mx-md-2 col-md-3 col-lg-3 col-xl-3">
                <label for="imagem">Imagem</label>
                <input type="file" class="form-control" id="imagem" name="imagem" value="{{$curso->imagem??old('imagem')}}">
                @error('imagem')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </section>


        <section class="row mt-2 px-0">
            <div class="px-0 col-12 mx-md-2 col-md-5 col-lg-4 col-xl-4">
                <label for="descricao">Descrição</label>
                <textarea name="descricao" id="" cols="30" rows="5" class="form-control" id="descricao"
                    name="descricao" placeholder="Digite a descrição do curso">{{$curso->descricao??old('descricao')}}</textarea>
            </div>

            <div class="px-0 col-12 mx-md-2 my-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" value="1" id="checkNativeSwitch" name="status" {{ $curso->status ?? old('status') ? 'checked' : '' }}>
                    <label class="form-check-label" for="checkNativeSwitch">Estado</label>
                </div>
            </div>
        </section>

        <section class="row pb-5 pb-md-1">
            <div class="px-0 col-12 mx-md-2 col-sm-6 col-md-3 mt-3 pb-5 pb-md-1">
                <input type="submit" value="{{isset($curso->id)? 'Atualizar' : 'Cadastrar'}}" class="btn {{isset($curso->id)? 'btn-warning' : 'btn-success'}}">
            </div>
        </section>
</section>
    </section>
    </form>
@endsection
