@extends('layout.app')
@section('app')
    @include('users.util.userNav')
    <h3 class="text-primary text-center text-md-start">Cadastrar usuário</h3>


    <section class="container-fluid p-0 p-md-2">
        <form action="{{route('user.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <section>
                @include('users.util.informacoes_pessoais')
            </section>

          

            <section>
                @include('users.util.curso')


                <script>
                    const USUARIO = @json(config('UserTable.USUARIO'));
                    console.log(USUARIO);


                    let informacao_curso = document.getElementById("informacao_curso");
                    let usuario = document.getElementById("user");
                    let data_inicio = document.getElementById("data_inicio");

                    informacao_curso.style.display = "none";


                    usuario.addEventListener("change", show_curso_info);


                    show_curso_info();


                    function show_curso_info() {

                        if (this.value == USUARIO[0]) {
                            informacao_curso.style.display = "block";
                            data_inicio.style.display = "block";

                        } else if (this.value == USUARIO[1]) {
                            informacao_curso.style.display = "block";
                            data_inicio.style.display = "none";
                        } else {
                            informacao_curso.style.display = "none";

                        }

                    }
                </script>
            </section>

            <section class="row mt-3 mt-md-4 text-center text-md-start">
                <div class="col-6 col-sm-3 col-md-2 px-1 ms-auto ">
                    <input type="submit" value="Cadastrar" class="btn btn-success w-100">
                </div>
            </section>


        </form>
    </section>
@endsection
