@extends('layout.app')
@section('content')
    <section class="container">
        <section class="row justify-content-center align-items-center" style="height: 70vh">

            <div class="col col-md-5 col-lg-4">
                <h3>Entrar</h3>
                <form action="{{route('authenticate')}}" method="POST" class="mt-3">
                    @csrf
                    <div class="">
                        <label for="email-or-tel">Email ou telefone</label>
                        <input type="text" name="email" id="email-or-tel" class="form-control shadow-sm">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="my-3">
                        <label for="password">Palavra-passe</label>
                        <input type="password" name="password" id="password" class="form-control shadow-sm">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <input type="submit" value="Entrar" class="btn btn-primary shadow-none w-100">
                        <p class="text-end  py-1">Esqueceu sua senha! <a href="{{ route('save') }}">Recuperar</a></p>

                    </div>
                    <div class="text-center">
                        {{-- @include('sign.util.img') --}}
                    </div>
                </form>
            </div>
        </section>
    </section>
@endsection
