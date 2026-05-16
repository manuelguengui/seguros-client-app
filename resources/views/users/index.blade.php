@extends('layout.app')
@section('app')
    @include('users.util.userNav')
    <h4 class="text-primary">Dashboard usuários</h4>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('usuarios') }}" method="GET">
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
                    <th>Nome</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Perfil</th>
                    <th class="text-center">Criado em</th>
                    <th class="text-center">Actualizado em</th>
                    <th class="text-center">Criado Por</th>
                    <th class="text-center">Actualizado por</th>
                    <th class="text-center">Acção</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $key => $user)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>
                        <td>{{ $user->nome??"" }}</td>
                        <td class="text-center">{{ $user->email??"" }}</td>
                        <td class="text-center">{{ $user->perfil??"" }}</td>
                        <td class="text-center">{{ $user->created_at ?? '' }}</td>
                        <td class="text-center">{{ $user->updated_at ?? '' }}</td>
                        <td class="text-center">{{ $user->created_by ?? '' }}</td>
                        <td class="text-center">{{ $user->updated_by ?? '' }}</td>
                        <td class="text-center">
                              <a href="{{route('apagar_usuarios', $user->id)}}" class="text-danger fs-6 mx-1"
                                title="Apagar"><i class="bi bi-trash" onclick="return confirm('Tens a certeza que desejas apagar o funcionário {{$user->nome??null}}')"></i></a>

                            <a href="{{route('editar_usuarios', $user->id)}}" class="text-primary fs-6 mx-1"
                                title="Editar"><i class="bi bi-pencil"></i></a>

                            <a href="{{route('mostrar_usuarios', $user->id)}}" class="text-dark fs-6 mx-1"
                                title="Visualizar"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum usuário encontrado para a pesquisa "{{request('search')}}"
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
    {{ $users->links() }}
@endsection
