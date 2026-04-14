@extends('layout.app')
@section('content')
    <section class="container">
        <h4 class="my-4">Cadastro de Aluno</h4>

        <div class="mt-2 mt-md-3">
            <form action="{{route('aluno.cadastrar')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <p class="pt-3 ps-2 bg-info text-bold"># INFORMAÇOES PESSOAIS</p>
                @include('autenticado.util.informacao_pessoal')

                <p class="pt-3 ps-2 bg-info mt-4 text-bold"># INFORMAÇOES DO CURSO</p>
                @include('autenticado.aluno.util.informacao_curso')

                <div class="mb-5 mt-3">
                    <input type="submit" value="Cadastrar aluno">
                </div>
            </form>
        </div>


    </section>
@endsection
