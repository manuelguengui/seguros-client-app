@extends('layout.app')
@section('content')
    <h4>Criar nova tarefa</h4>

    {{-- <form action="{{ route('task.store') }}" method="post"> --}}
        <form action="">
        @csrf
        <div class="row px-3">


            <div class="col">
                <div>
                    <label for="task" class="m-0">Tarefa</label>
                    <select name="task" id="task" class="form-control shadow-none">
                        <option value="">Selecione tarefa</option>
                        <option value="">Trabalho escolar</option>
                        <option value="">Digitalização de documento</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div>
                    <label for="theme" class="m-0">Tema (opcional)</label>
                    <input type="text" name="theme" id="theme" class="form-control shadow-none">
                </div>
            </div>

            <div class="col">
                <div>
                    <label for="owner" class="m-0">Propretário</label>
                    <input type="text" name="owner" id="owner" class="form-control shadow-none"
                        placeholder="Nome do cliente">
                </div>
            </div>
            <div class="w-100 my-2"></div>
            <div class="col">
                <div>
                    <label for="bi" class="m-0">N° B.I</label>
                    <input type="text" name="bi" id="bi" class="form-control shadow-none">
                </div>
            </div>

            <div class="col-5">
                <div>
                    <label for="date" class="m-0">Data da entrega do tarefa</label>
                    <input type="datetime-local" name="date" id="date" class="form-control shadow-none">
                </div>
            </div>

            <div class="w-100 my-2"></div>

            <div class="col-5">
                <div>
                    <label for="desc" class="m-0">Descrição (opcional)</label>
                    <textarea name="date" id="desc" cols="19" rows="5" class="form-control shadow-none"> </textarea>

                </div>
            </div>

            <section class="d-flex justify-content-between mt-3">
                <div >
                    {{-- <a href="{{ route('task.task') }}" class="btn btn-warning shadow-none">Voltar</a> --}}
                </div>

                <div>
                    <input type="submit" value="Criar tarefa" class="btn btn-success">
                </div>
            </section>

        </div>
    </form>
@endsection
