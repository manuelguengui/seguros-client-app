@extends('layout.app')
@section('app')
    @include('users.util.userNav')
    <h2 class="text-primary">Dashboard alunos</h2>
    <section class="table-responsive">

        <section class="text-end">
            <form action="{{ route('aluno') }}" method="GET">
                @csrf

                <div class="btn-group mb-1">
                    <select name="sexo" id="sexo" class="form-control shadow-none">
                        <option value="">Todos</option>
                        @foreach (config('UserTable.SEXO') as $sexo)
                            <option value="{{ $sexo }}" {{ request('sexo') == $sexo ? 'selected' : '' }}>
                                {{ $sexo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="btn-group mb-1">
                    <select name="curso" id="curso" class="form-control shadow-none">
                        <option value="">Todos</option>
                        @foreach ($cursos as $curso)
                            <option value="{{ $curso->id }}" {{ request('curso') == $curso->id ? 'selected' : '' }}>
                                {{ $curso->curso }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none"
                        placeholder="Pesquisar nome ou documento" value="{{ request('search') }}">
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
                    <th class="text-center">Curso</th>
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
                        <td class="text-center">{{ $key }}</td>
                        <td>{{ $user->nome }}</td>
                        <td class="text-center">{{ $user->email }}</td>
                        <td class="text-center">{{ $user->doc_num }}</td>
                        <td class="text-center">{{ $user->sexo }}</td>
                        <td class="text-center">{{ $user->curso }}</td>
                        <td class="text-center">{{ $user->criado_em ?? 'Vazio' }}</td>
                        <td class="text-center">{{ $user->actualizado_em ?? 'Vazio' }}</td>
                        <td class="text-center">{{ $user->criado_por ?? 'Vazio' }}</td>
                        <td class="text-center">{{ $user->actulizado_por ?? 'Vazio' }}</td>
                        <td class="text-center">
                            <a href="{{ route('delete.aluno', $user->userId) }}" class="text-danger fs-6 mx-1"
                                title="Apagar"><i class="bi bi-trash"></i></a>
                            <a href="{{ route('edit.aluno', $user->userId) }}" class="text-primary fs-6 mx-1"
                                title="Editar"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('show.aluno', $user->userId) }}" class="text-info fs-6 mx-1"
                                title="Visualizar"><i class="bi bi-eye"></i></a>
                        </td>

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
