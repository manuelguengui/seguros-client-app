@extends('layout.app')
@section('app')
    @include('util.dashboardNav')
    <h4 class="text-primary">Dashboard seguros</h4>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('usuarios') }}" method="GET">
                @csrf

                <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none" placeholder="Nom ou email"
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
                    <th class="text-center">Seguro</th>
                    <th class="text-center">Início do seguro</th>
                    <th class="text-center">Fim do seguro</th>
                    <th class="text-center">status</th>
                    <th class="text-center">Acriado em</th>
                    <th class="text-center">Actualizado em</th>
                    <th class="text-center">Criado Por</th>
                    <th class="text-center">Actualizado por</th>
                    <th class="text-center">Acção</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($seguros as $key => $seguro)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>
                        <td>{{ $seguro->empresa ?? '' }}</td>
                        <td class="text-center">{{ $seguro->nif ?? '' }}</td>
                        <td class="text-center">{{ $seguro->seguro ?? '' }}</td>
                        <td class="text-center">{{ $seguro->inicio_data_seguro ?? '' }}</td>
                        <td class="text-center">{{ $seguro->fim_data_seguro ?? '' }}</td>
                        <td class="text-center">
                            @if ($seguro->fim_data_seguro && \Carbon\Carbon::parse($seguro->fim_data_seguro)->isFuture())
                                <span class="badge bg-success">Válido</span>
                            @else
                                <span class="badge bg-danger">Vencido</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $seguro->created_at ?? '' }}</td>
                        <td class="text-center">{{ $seguro->updated_at ?? '' }}</td>
                        <td class="text-center">{{ $seguro->created_by ?? '' }}</td>
                        <td class="text-center">{{ $seguro->updated_by ?? '' }}</td>
                        <td class="text-center">

                            {{-- @if (Auth::user()->perfil == config('UserTable.PERFIL')[2]) --}}
                                <a href="{{route('apagar_pagamento', $seguro->pagamento_id)}}" class="text-danger fs-6 mx-1" title="Apagar" onclick="return confirm('Tens a certeza que desejas apagar o pagamento do seguro da empresa  {{$seguro->empresa}}')"><i class="bi bi-trash"></i></a>
                            {{-- @endif --}}

                            {{-- @if (Auth::user()->perfil == config('UserTable.PERFIL')[5]) --}}


                            <a href="{{route('editar_pagamento', [$seguro->empresa_id, $seguro->seguro_id, $seguro->pagamento_id])}}" class="text-primary fs-6 mx-1" title="Editar"><i class="bi bi-pencil"></i></a>
                            {{-- @endif --}}

                            {{-- @if (Auth::user()->perfil == config('UserTable.PERFIL')[5]) --}}
                            <a href="" class="text-dark fs-6 mx-1" title="Editar"><i class="bi bi-eye"></i></a>
                            {{-- @endif --}}

                            <a href="{{route('cadastro_pagamento', [$seguro->empresa_id, $seguro->seguro_id, $seguro->pagamento_id])}}" class="text-warning fs-6 mx-1" title="Actualizar seguro"><i class="bi bi-arrow-clockwise"></i></i></a>
                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum pagamento encontrado para pesquisa "{{ request('search') }}"
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>



        </table>
    </section>
    {{ $seguros->links() }}
@endsection
