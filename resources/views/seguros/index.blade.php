@extends('layout.app')
@section('app')
    @include('seguros.util.SegurosNav')
    <h4 class="text-primary">Dashboard seguros</h4>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('seguro') }}" method="GET">
                @csrf

                <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none"
                        placeholder="Nom ou email" value="{{request('search')}}">
                    <button type="submit" class="btn btn-outline-primary bi bi-search shadow-none"> </button>
                </div>

            </form>
        </section>
        <table class="table table-striped table-hover table-primary table-sm table-bordered">
            <thead class="table-dark text-white">
                <tr>
                    <th class="text-center">#</th>
                    <th>Seguro</th>
                    <th class="text-center">Valor</th>
                    <th class="text-center">ACriado em</th>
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
                        <td>{{ $seguro->seguro??"" }}</td>
                        <td class="text-center">{{ $seguro->valor??"" }}</td>
                        <td class="text-center">{{ $seguro->created_at ?? '' }}</td>
                        <td class="text-center">{{ $seguro->updated_at ?? '' }}</td>
                        <td class="text-center">{{ $seguro->created_by ?? '' }}</td>
                        <td class="text-center">{{ $seguro->updated_by ?? '' }}</td>
                        <td class="text-center">

                              <a href="{{route('apagar_seguro', $seguro->id)}}" class="text-danger fs-6 mx-1"
                                title="Apagar"><i class="bi bi-trash" onclick="return confirm('Tens a certeza que desejas apagar o {{$seguro->seguro??null}}')"></i></a>

                            <a href="{{route('editar_seguro', $seguro->id)}}" class="text-primary fs-6 mx-1"
                                title="Editar"><i class="bi bi-pencil"></i></a>

                            <a href="{{route('mostrar_seguro', $seguro->id)}}" class="text-dark fs-6 mx-1"
                                title="Visualizar"><i class="bi bi-eye"></i></a>
                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum seguro cadastrado para "{{ request('search') }}"
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody> 



        </table>
    </section>
    {{ $seguros->links() }}
@endsection
