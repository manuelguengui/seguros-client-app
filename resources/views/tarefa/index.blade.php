@extends('layout.app')
@section('app')
    @include('tarefa.util.tarefaNav')
    <h2 class="text-primary">Dashboard Tarefas</h2>
    <section class="conatiner-fluid">
        <section class="table-responsive">

            <section class="text-end">
                <form action="{{ route('tarefa') }}" method="GET">
                    @csrf
                    <div class="btn-group mb-1">
                        <input type="search" name="search" class="form-control shadow-none"
                            placeholder="Pesquisar cliente ou tel">
                        <button type="submit" class="btn btn-outline-success bi bi-search shadow-none" value="{{request('search')}}"> </button>
                    </div>

                </form>
            </section>


            <table class="table table-striped table-hover table-primary table-sm table-bordered">
                <thead class="table-dark text-white">
                    <tr>
                        <th class="text-center">#</th>

                        <th class="text-center">Tarefa</th>
                        <th class="text-center">Cliente</th>
                        <th class="text-center">Telefone</th>
                        <th class="text-center">Data de engreta</th>
                        <th class="text-center">Funcionário</th>
                        <th class="text-center">Criado em</th>
                        <th class="text-center">Actualizado em</th>
                        <th class="text-center">Actualizado por</th>
                        <th class="text-center">Estado</th>

                        <th class="text-center">Acção</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tarefas as $key => $tarefa)
                        <tr>
                            <td class="text-center">{{ $key }}</td>

                            <td class="text-center">{{ $tarefa->tarefa }}</td>
                            <td class="text-center">{{ $tarefa->cliente }}</td>
                            <td class="text-center">{{ $tarefa->cliente_tel }}</td>
                            <td class="text-center">{{ $tarefa->data_entrega }}</td>
                            <td class="text-center">{{ $tarefa->nome }}</td>
                            <td class="text-center">{{ $tarefa->criado_em }}</td>
                            <td class="text-center">{{ $tarefa->actualizado_em }}</td>
                            <td class="text-center">{{ $tarefa->actualizado_po }}</td>
                            <td class="text-center"><span
                                    class="{{ $tarefa->status? 'bg-success' : 'bg-warning' }} px-2 pb-1 rounded-pill">{{ $tarefa->status?"Concluída": "Pendente" }}</span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('delete.funcionario', $tarefa->tarefa_id) }}" class="text-danger fs-6 mx-1"
                                    title="Apagar"><i class="bi bi-trash"></i></a>
                                <a href="{{ route('edit.funcionario', $tarefa->tarefa_id) }}" class="text-primary fs-6 mx-1"
                                    title="Editar"><i class="bi bi-pencil"></i></a>
                                <a href="{{ route('show.funcionario', $tarefa->tarefa_id) }}" class="text-info fs-6 mx-1"
                                    title="Visualizar"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100">
                                <div class="alert alert-warnin text-center fw-bolder">
                                    Nenhum curso cadastrado
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>



            </table>
        </section>
    @endsection
