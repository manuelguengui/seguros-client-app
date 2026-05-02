@extends('layout.app')
@section('app')
    @include('users.util.userNav')
    <h2 class="text-primary">Dashboard usuários</h2>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('user') }}" method="GET">
                @csrf

                <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none"
                        placeholder="Pesquisar nome ou documento" value="{{request('search')}}">
                    <button type="submit" class="btn btn-outline-success bi bi-search shadow-none"> </button>
                </div>

            </form>
        </section>
        <table class="table table-striped table-hover table-primary table-sm table-bordered">
            <thead class="table-dark text-white">
                <tr>
                    <th class="text-center">#</th>
                    <th>Nome</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">N° Documento</th>
                    <th class="text-center">sexo</th>
                    <th class="text-center">Perfil</th>
                    <th class="text-center">Criado em</th>
                    <th class="text-center">Actualizado em</th>
                    <th class="text-center">Criado Por</th>
                    <th class="text-center">Actualizado por</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $key => $user)
                    <tr>
                        <td class="text-center">{{ $key }}</td>
                        <td>{{ $user->nome }}</td>
                        <td class="text-center">{{ $user->email }}</td>
                        <td class="text-center">{{ $user->N_Documento }}</td>
                        <td class="text-center">{{ $user->sexo }}</td>
                        <td class="text-center">{{ $user->acesso }}</td>
                        <td class="text-center">{{ $user->created_at ?? 'Vazio' }}</td>
                        <td class="text-center">{{ $user->updated_at ?? 'Vazio' }}</td>
                        <td class="text-center">{{ $user->created_by ?? 'Vazio' }}</td>
                        <td class="text-center">{{ $user->updated_by ?? 'Vazio' }}</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum usuário encontrado
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>



        </table>
    </section>
    {{ $users->links() }}
@endsection
