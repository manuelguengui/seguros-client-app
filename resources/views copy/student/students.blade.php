@extends('layout.app')
@section('content')
  <section class="container-fluid">
    <div class="d-flex justify-content-between">
            <h4>Estudantes</h4>

             <ul class="list-inline">
                <li class="list-inline-item"><a href="{{ route('dashboard') }}"
                        class="text-decoration-none">Dashboard</a></li>/
                <li class="list-inline-item"><a href="#"
                        class="text-decoration-none">Alunos</a></li>
            </ul>
        </div>


        <div class="mt-4">
          <div class="row justify-content-end g-1">
            <div class="col-5 col-md-3 col-lg-2 m-0">
              <select name="" id="" class="form-control shadow-none form-control-sm">
                <option value="">Nenhum selec</option>
              </select>
            </div>
            <div class="col-5 col-md-3 col-lg-2 m-0">
              <select name="" id="" class="form-control shadow-none form-control-sm">
                <option value="">Todos</option>
              </select>
            </div>
          </div>

          <div>
            @include('student.util.table')
          </div>
        </div>
  </section>
@endsection