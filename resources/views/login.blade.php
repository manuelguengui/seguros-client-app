@extends("layouts.app")
@section("conteudo")
    <body>
    <div class="row justify-content-center">
        <div class="col-4">
            <form action="{{route("entrar")}}" method="post">
            @csrf

            <h2 class="my-5 text-center">Login</h2>
                <div class>
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control">
                    @error("email")
                      <p class="text-danger">{{$message}}</p>
                    @enderror
                </div>

                <div class="mt-3">
                    <label for="email">Palavra-passe</label>
                    <input type="password" name="passe" class="form-control">
                    @error("passe")
                      <p class="text-danger">{{$message}}</p>
                    @enderror
                </div>
                
                <div class="mt-4 text-center">
                    <button class="btn btn-primary mx-2">Entrar</button>
                    <button class="btn btn-primary mx-2" type="reset">Limpar</button>
                </div>
            </form>
        </div>
    </div>
</body>
@endsection