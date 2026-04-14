@extends('layout.app')
@section('content')
    <section class="container">


        <form action="{{ route('task.store') }}" method="post">
            @csrf
            <div class="row px-3 mt-2">
                <h4>Criar nova tarefa</h4>

                <div class="col-12 col-md-6 col-lg">
                    <div>
                        <label for="task" class="m-0">Tarefa</label>
                        <input type="text" name="task" id="task" class="form-control shadow-none">
                        @error('task')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div>
                        <label for="type" class="m-0">Tipo de tarefa</label>
                        <select type="text" name="type" id="type" class="form-control shadow-none">
                            <option value="">Trabalho escolar</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div>
                        <label for="date" class="m-0">Data de entrega</label>
                        <input type="date" name="date" id="date" class="form-control shadow-none"
                            placeholder="Nome do cliente">
                        @error('date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="row mt-1 mt-sm-3">

                    <div class="col-12 col-md-4">
                        <div>
                            <label for="owner" class="m-0">Nome</label>
                            <input type="text" name="owner" id="owner" class="form-control shadow-none"v
                                placeholder="Nome do cliente">
                            @error('owner')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div>
                            <label for="tel" class="m-0">Telefone</label>
                            <input type="tel" name="tel" id="tel" class="form-control shadow-none">
                        </div>
                    </div>

                    <div class="col-12 col-md">
                        <div>
                            <label for="desc" class="m-0">Descrição (opcional)</label>
                            <textarea name="desc" id="desc" cols="19" rows="5" class="form-control shadow-none"> </textarea>

                        </div>
                    </div>
                </div>


                <div>
                    <input type="submit" value="Criar tarefa" class="btn btn-success">
                </div>


            </div>
        </form>

    </section>
@endsection
