@extends('layout.app')
@section('app')
    <section class="container">
        <section class="row justify-content-center align-items-center" style="height: 70vh">

            <div class="col col-md-5 col-lg-4">
                <h4 class="text-center">Recuperar senha</h4>
                <form action="{{ route('recuperar') }}" method="POST">
                    @csrf
                    <div class="my-3">
                        @if ($code ?? false)
                            <p class="text-center ">Enviamos um email para <br> {{ $email ?? '' }}</p>
                            <input type="password" name="code" id="code" class="form-control shadow-sm"
                                placeholder="Digite o codigo envido para {{ $email ?? '' }}">
                            @error('code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        @endif
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" class="form-control shadow-sm"
                            placeholder="Digite teu email" {{ $code ?? false ? 'readonly' : '' }}
                            value="{{ $email ?? old("email") }}">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    <div>
                        <input type="submit" value="Recuperar" class="btn btn-primary shadow-none w-100">
                        <p class="text-center  py-1">Clica aqui para <a href="{{ route('login') }}">entrar</a></p>
                    </div>
                    <div class="text-center">
                        @include('util.logo')
                    </div>
                </form>
            </div>
        </section>
    </section>
@endsection
