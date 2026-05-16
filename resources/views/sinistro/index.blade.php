@extends('layout.app')
@section('app')
    @include('util.dashboardNav')
    <h4 class="text-primary">Dashboard Sinistros</h4>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('sinistros') }}" method="GET">
                @csrf

                <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none" placeholder="Empresa, nif ou sinistro"
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary bi bi-search shadow-none"> </button>
                </div>

            </form>
        </section>
        <table class="table table-striped table-hover table-primary table-sm table-bordered">
            <thead class="table-dark text-white">
                <tr>
                    <th class="text-center">#</th>
                    <th>Empresa</th>
                    <th class="text-center">N.I.F</th>
                    <th class="text-center">Sinistro</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Data da ocorrência</th>
                    <th class="text-center">Criado em</th>
                    <th class="text-center">Actualizado em</th>
                    <th class="text-center">Acção</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sinistros as $key => $sinistro)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>
                        <td>{{ $sinistro->empresa ?? '' }}</td>
                        <td class="text-center">{{ $sinistro->nif ?? '' }}</td>
                        <td class="text-center">{{ $sinistro->sinistro ?? '' }}</td>
                        <td class="text-center p-1">
                            <span class="badge {{ $sinistro->status ?? '' ? 'bg-success' : 'bg-warning' }}">{{ $sinistro->status ?? '' ? 'Active' : 'Inativo' }}</span>
                        </td>
                        <td class="text-center">{{ $sinistro->data ?? '' }}</td>
                        <td class="text-center">{{ $sinistro->created_at ?? '' }}</td>
                        <td class="text-center">{{ $sinistro->updated_at ?? '' }}</td>
                        <td class="text-center">
                            {{-- <a href="{{ route('apagar_usuarios', $sinistro->id) }}" class="text-danger fs-6 mx-1"
                                title="Apagar"><i class="bi bi-trash"></i></a>

                            <a href="{{ route('editar_usuarios', $sinistro->id) }}" class="text-primary fs-6 mx-1"
                                title="Editar"><i class="bi bi-pencil"></i></a> --}}

                            <a href="{{ route('mostrar_usuarios', $sinistro->id) }}" class="text-dark fs-6 mx-1"
                                title="Visualizar"><i class="bi bi-eye"></i></a>
                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum sinistro encontrado para "{{ request('search') }}"
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>



        </table>
    </section>
    {{ $sinistros->links() }}
@endsection
