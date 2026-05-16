@extends('layout.app')
@section('app')
    @include('util.dashboardNav')
    <h4 class="text-primary">Dashboard Agendamento</h4>

    <form
        action="{{ $agendamento ?? false ? route('actualizar_agendamento', $agendamento->id) : route('cadastrar_agendamento') }}"
        method="POST">
        @if ($agendamento ?? false)
            <h4>Editar Agendamento</h4>
            @method('put')
        @endif

        @csrf

        <section class="row">
            <div class="col-12 col-md-4 my-1 my-md-2">
                <label for="agendamento">Data do agendamento:</label>
                <input type="datetime-local" name="agendamento" id="agendamento" class="form-control shadow-none"
                    value="{{ $agendamento_data ?? old('agendamento') }}">
                @error('agendamento')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <section class="row">
                <div class="col-12 col-md-1 my-1 my-md-2 ">
                    @if ($agendamento ?? false)
                        <input type="submit" value="Actualizar agendamento" class="btn btn-success">
                    @else
                        <input type="submit" value="Cadastrar agendamento" class="btn btn-success">
                    @endif
                </div>
            </section>

    </form>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('agendamentos') }}" method="GET">
                @csrf



                <div class="btn-group mb-1">
                    <select name="status" id="status" class="form-select form-control shadow-none w-25">
                        <option value="">Todos</option>
                        @foreach (config('Util.STATUS_AGENDAMENTO') as $key => $status)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $status }}</option>
                        @endforeach
                    </select>
                    <input type="search" name="search" class="form-control shadow-none w-100" placeholder="Nome ou nif"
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
                    <th class="text-center">Agendamento</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Criado em</th>
                    <th class="text-center">Actualizado em</th>
                    <th class="text-center">Acção</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($agendamentos as $key => $agendamento)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>
                        <td>{{ $agendamento->empresa ?? 'Nenhuma empresa' }}</td>
                        <td class="text-center">{{ $agendamento->nif ?? 'Nenhum N.I.F' }}</td>
                        <td class="text-center">{{ $agendamento->data ?? '' }}</td>
                        <td class="text-center">
                            @if ($agendamento->status)
                                <span class="badge bg-success">{{ config('Util.STATUS_AGENDAMENTO')[1] }}</span>
                            @else
                                <span class="badge bg-danger">{{ config('Util.STATUS_AGENDAMENTO')[0] }}</span>
                            @endif

                        </td>
                        <td class="text-center">{{ $agendamento->created_at ?? '' }}</td>
                        <td class="text-center">{{ $agendamento->updated_at ?? '' }}</td>
                        <td class="text-center">

                            <a href="{{ route('apagar_agendamento', $agendamento->id) }}" class="text-danger fs-6 mx-1"
                                title="Apagar"><i class="bi bi-trash"
                                    onclick="return confirm('Tens a certeza que desejas apagar o com a empresa {{ $agendamento->empresa ?? null }} ?')"></i></a>

                            <a href="{{ route('editar_agendamento', $agendamento->id) }}" class="text-primary fs-6 mx-1"
                                title="Editar"><i class="bi bi-pencil"></i></a>


                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum agendamento encontrado
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>



        </table>
    </section>
    {{ $agendamentos->links() }}
@endsection
