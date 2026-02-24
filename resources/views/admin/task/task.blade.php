@extends('layout.app')
@section('content')
    <section class="container-fluid">


        <div class="d-flex justify-content-between">
            <h4>Tarefas</h4>

            <ul class="list-inline">
                <li class="nav-item list-inline-item"><a href="{{route('home')}}" class="text-decoration-none nav-link">Home</a></li>/
                <li class="nav-item list-inline-item"><a href="{{route('task')}}" class="text-decoration-none nav-link">Tarefas</a></li>
            </ul>
            
            </ul>
        </div>


    <div class="d-flex justify-content-between p-0 mx-0 mt-4 mb-1">
        <div class="btn-group-sm btn-group py-0">
            <a href="" class="btn btn-outline-primary shadow-none">Tarefas realizadas</a>
            <a href="" class="btn btn-outline-primary shadow-none">Tarefas não realizadas</a>
        </div>
    </div>

    <section class="mb-4">
    @include('admin.task.util.table')
        
    </section>


    <div>
        <section class="row gap-2 px-3">
            {{-- layout que contem os gráficos --}}
            {{-- @include('task.layout.chart') --}}
        </section>
    </div>
    </section>
@endsection
