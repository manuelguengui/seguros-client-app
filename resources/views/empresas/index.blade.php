@extends('layout.app')
@section('app')
    @include('empresas.util.empresaNav')
    <h4 class="text-primary">Empresas </h4>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('empresas') }}" method="GET">
                @csrf

                <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none"
                        placeholder="Nome, nif ou n° da apólice" value="{{ request('search') }}">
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
                    <th class="text-center">N° de Apólice</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Telefone</th>
                    <th class="text-center">Criado em</th>
                    <th class="text-center">Actualizado em</th>
                    <th class="text-center">Criado Por</th>
                    <th class="text-center">Actualizado por</th>
                    <th class="text-center">Acção</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($empresas as $key => $empresa)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>
                        <td>{{ $empresa->empresa }}</td>
                        <td class="text-center">{{ $empresa->nif ?? '' }}</td>
                        <td class="text-center">{{ $empresa->apolice_id ?? '' }}</td>
                        <td class="text-center">{{ $empresa->email ?? '' }}</td>
                        <td class="text-center">{{ $empresa->telefone ?? '' }}</td>
                        <td class="text-center">{{ $empresa->created_at ?? '' }}</td>
                        <td class="text-center">{{ $empresa->updated_at ?? '' }}</td>
                        <td class="text-center">{{ $empresa->created_by ?? '' }}</td>
                        <td class="text-center">{{ $empresa->updated_by ?? '' }}</td>
                        <td class="text-center">
                            <a href="{{ route('apagar_empresa', $empresa->id) }}" class="text-danger fs-6 mx-1"
                                title="Apagar"><i class="bi bi-trash" onclick="return confirm('Tens a certeza que desejas eliminar {{$empresa->empresa}}') "></i></a>


                            <a href="{{ route('editar_empresa', $empresa->id) }}" class="text-primary fs-6 mx-1"
                                title="Editar"><i class="bi bi-pencil"></i></a>


                            <a href="{{ route('mostrar_empresa', $empresa->id) }}" class="text-dark fs-6 mx-1"
                                title="Visualizar"><i class="bi bi-eye"></i></a>

                            <a href="{{ route('mostrar_empresa', $empresa->id) }}" class="text-dark fs-6 mx-1"
                                title="apólice"><i class="bi bi-file-earmark-pdf-fill "></i></a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhuma empresa encontrada para a pequisa "{{ request('search') }}"
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>



        </table>
    </section>
    {{ $empresas->links() }}
@endsection
