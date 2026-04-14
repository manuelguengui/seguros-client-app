@extends('layout.app')
@section('content')
    <section class="container-fluid">
        <div class="row justify-content-center">
            @include('util.alert')
        </div>

        <div class="d-flex justify-content-between">
            <h4>Tarefas</h4>

            <ul class="list-inline">
                <li class="nav-item list-inline-item"><a href="{{ route('dashboard') }}"
                        class="text-decoration-none nav-link">Home</a></li>/
                <li class="nav-item list-inline-item"><a href="{{ route('task') }}"
                        class="text-decoration-none nav-link">Tarefas</a></li>
            </ul>

            </ul>
        </div>


        <div class="d-flex justify-content-between p-0 mx-0 mt-4 mb-1">
            <div class="btn-group-sm btn-group py-0">
                <a href="{{route('tasks.index')}}"
                    class="btn btn-outline-primary {{ $undone?? '' }} shadow-none">Tarefas não
                    realizadas</a>
                <a href="{{route('tasks.done')}}" class="btn btn-outline-primary shadow-none {{ $done?? '' }}">Tarefas realizadas</a>
            </div>

            <a href="{{ route('task.create') }}" class="btn btn-success">Criar tarefa</a>
        </div>

        <section class="mb-4">
            @include('task.util.table')
        </section>
        @endsection
