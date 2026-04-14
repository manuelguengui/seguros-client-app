@extends('layout.app')
@section('content')
    <section class="container">
        <div class="d-flex justify-content-between my-2">
            <h4>Cadastro de estudante</h4>

            <ul class="list-inline">
                <li class="list-inline-item"><a href="{{ route('dashboard') }}"
                        class="text-decoration-none">Dashboard</a></li>/
                <li class="list-inline-item"><a href="#"
                        class="text-decoration-none">Cadastro de Aluno</a></li>
            </ul>
        </div>



        <div class="mt-2 mt-md-3">
            <form action="{{route('student.create_next')}}" method="POST">
                @include('util.create')

                <div>
                    <div class="d-flex justify-content-between mt-3">
                        <div>
                            <button type="reset" cla class="btn btn-warning shadow-none" id="reset"> Limpar </button>
                        </div>
                        <div>
                            <button type="submit" cla class="btn btn-success shadow-none fa fa-forward"> Next </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>


    </section>
@endsection
