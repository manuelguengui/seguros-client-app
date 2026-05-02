@extends('layout.app')

@section('app')
        @include('curso.util.cursoNav')


    <h2 class="text-primary">Dashboard cursos</h2>

    <div class="mt-5">
         <section class="row justify-content-center">
            <div class="col-10 col-md-4">
                @include('layout.util.message')
            </div>
        </section>

        <section class="table-responsive">

            <section class="text-end">
                <form action="{{route("curso")}}" method="GET">
                  @csrf
                 
                   <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none" placeholder="Pesquisar curso" value="{{request('search')}}"
                    <button type="submit" class="btn btn-outline-success bi bi-search shadow-none"> </button>
                  </div>

                </form>
              </section>
            <table class="table table-striped table-hover table-primary table-sm table-bordered">
            <thead class="table-dark text-white">
                <tr>
                    <th class="text-center">#</th>
                    <th>Curso</th>
                    <th class="text-center">Inscrição</th>
                    <th class="text-center">Mensalidade</th>
                    <th class="text-center">Duração</th>
                    <th class="text-center">Acção</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($cursos as $key => $curso)
                    <tr>
                        <td class="text-center">{{ $key }}</td>
                        <td>{{ $curso->curso }}</td>
                        <td class="text-center">{{ $curso->inscricao }}</td>
                        <td class="text-center">{{ $curso->mensalidade }}</td>
                        <td class="text-center">{{ $curso->duracao }}</td>
                        <td class="text-center">
                            <a href="{{ route('curso.delete', $curso->id) }}" class="text-danger fs-6 mx-2" title="Apagar"><i class="bi bi-trash"></i></a>
                            <a href="{{ route('curso.edit', $curso->id) }}" class="text-primary fs-6 mx-2" title="Editar"><i class="bi bi-pencil"></i></a>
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
 {{$cursos->links()}}

    </div>
@endsection
