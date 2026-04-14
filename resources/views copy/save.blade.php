@extends('layout.app')
@section('content')
    <section class="container">
        <section class="row justify-content-center align-items-center" style="height: 70vh">

            <div class="col col-md-5 col-lg-4">
                <h3>Recuperar senha</h3>
                <form action="">

                    <div class="my-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control shadow-sm"
                            placeholder="Digite teu email">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <input type="submit" value="Recuperar" class="btn btn-primary shadow-none w-100">
                        <p class="text-end  py-1"><a href="{{ route('login') }}">entrar</a></p>
                    </div>
                    <div class="text-center">
                        {{-- @include('util.img') --}}
                    </div>
                </form>
            </div>
        </section>
    </section>
@endsection
