@extends('layout.app')
@section('app')
    @include('users.util.userNav')
    @if ($user ?? false)
        <h3 class="text-primary text-center text-md-start">Editar</h3>
    @else
        <h3 class="text-primary text-center text-md-start">Cadastrar usuário</h3>
    @endif


    <form action="{{ ($user??false)? route('actualizar_usuarios', $user->id): route('cadastar_usuarios') }}" method="POST">
        @if ($user ?? false)
            @method('PUT')
        @endif

        @csrf
        <section class="row">
            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control shadow-none"
                    placeholder="Digite o nome do usuário" value="{{ $user->nome ?? old('nome') }}">
                @error('nome')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" class="form-control shadow-none"
                    placeholder="Digite o email do usuário" value="{{ $user->email ?? old('email')}}">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="perfil">Perfil</label>
                <select name="perfil" id="perfil" class="form-control shadow-none">
                    <option>Seleciona perfil</option>
                    @foreach (config('UserTable.PERFIL') as $perfil)
                        <option value="{{ $perfil }}" {{ ($user->perfil ?? old('perfil')) == $perfil ? 'selected' : '' }}>
                            {{ $perfil }}</option>
                    @endforeach
                </select>
                @error('perfil')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>





        </section>

        <section class="row justify-content-end">
            <dv class="col-12 col-md-1">

                @if ($user ?? false)
                    <input type="submit" value="Actualizar" class="btn btn-success shadow-none w-100">
                @else
                    <input type="submit" value="cadastar" class="btn btn-primary shadow-none w-100">
                @endif
            </dv>
        </section>

    </form>
@endsection
