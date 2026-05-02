@extends('layout.app')
@section('app')
    @include('tarefa.util.tarefaNav')


    <section class="container-fluid">

        <h2 class="text-center text-md-start text-primary mt-1 mb-3">Criar Tarefa</h2>
        <section class="row justify-content-center">
            <div class="col-10 col-md-4">
                @include('layout.util.message')
            </div>
        </section>
        <form action="{{ route('store.tarefa') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 p-1">
                    <label for="tarefa" class="form-label m-0">Tarefa</label>
                    <input type="text" name="tarefa" id="tarefa" class="form-control shadow-none">
                    @error('tarefa')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 p-1">
                    <label for="cliente" class="form-label m-0">Nome</label>
                    <input type="text" id="cliente" name="cliente" class="form-control shadow-none"
                        placeholder="Digite o nome do cliente">
                    @error('cliente')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 p-1">
                    <label for=""class="form-label m-0" for="telefone">Telefone</label>
                    <input type="text" id="telefone" name="telefone" class="form-control shadow-none"
                        placeholder="digite número do cliente">
                    @error('telefone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>



            <div class="row mt-1">
                <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 p-1">
                    <label for="data_entrega" class="form-label m-0">Data da entrega</label>
                    <input type="date" name="data_entrega" id="data_entrega" class="form-control shadow-none">
                    @error('data_entrega')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div class="col-12 p-1">
                    <div class="row">
                        <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 p-1">
                            <label for="descricao" class="form-label m-0">Descrição</label>
                            <textarea name="descricao" id="descricao" cols="30" rows="5" class="form-control shadow-none"
                                placeholder="Descrição"></textarea>
                            @error('descricao')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-12 p-1">
                    <div class="row my-4">
                        <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-3 p-1">
                            <input type="submit" value="Cadastar" class="btn btn-success">

                        </div>
                    </div>
                </div>


            </div>




        </form>
    </section>
@endsection
