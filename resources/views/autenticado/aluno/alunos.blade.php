@extends('layout.app')
@section('content')

<table class="table table-bordered table-sm table-hover">
  <thead>
      <tr class="table-dark">
        <th>Nome</th>
        <th>Curso</th>
      </tr>
  </thead>


  <tbody>
    @foreach ($alunos as $aluno)
        <tr>
          <td>{{$aluno->nome}}</td>
          <td>{{$aluno->get_alunos->curso}}</td>
        </tr>
    @endforeach
  </tbody>
</table>
@endsection