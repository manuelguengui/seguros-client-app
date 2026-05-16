@extends('layout.app')
@section('app')
    <section class="container-fluid p-0">
        <section class="row justify-content-center align-items-center" style="height: 70vh">

            <div class="col-12 col-md-5 col-lg-4 col-lg-4 col-xl-4 col-xxl-4">
                <h3 class="text-center">Entrar</h3>
                <form action="{{ route('logar') }}" method="POST" class="mt-3">
                    @csrf

                    @error('credenciais')
                        <div class="alert alert-danger">
                            <span class="text-danger">{{ $message }}</span>
                        </div>
                        
                    @enderror


                    <div class="">
                        <label for="email-or-tel">Email</label>
                        <input type="text" name="email" id="email-or-tel" class="form-control shadow-sm"
                            placeholder="Digite email da sua conta">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="my-3">
                        <label for="password">Palavra-passe</label>
                        <input type="password" name="password" id="password" class="form-control shadow-sm"
                            placeholder="Digite a palavra-passe da sua conta">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <input type="submit" value="Entrar" class="btn btn-primary shadow-none w-100">
                        <p class="text-center  py-1">Esqueceu sua palavra-passe! <br> <a href="{{route('recuperar_senha')}}">Recuperar</a></p>

                    </div>
                    <div class="text-center">
                        @include('util.logo')
                    </div>
                </form>
            </div>
        </section>
    </section>
@endsection
