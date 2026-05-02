@extends('layout.app')
@section('app')
    <h2 class="mt-2 mb-3 text-primary">Dashboard</h2>

    <section class="container-fluid p-0 m-0">
        <section class="row">
            <div class="col-12 table-responsive">

              <section class="text-end">
                <form action="{{route("dashboard")}}" method="GET">
                  @csrf
                 
                  <div class="btn-group mb-1">
                    <select name="curso" id="curso" class="form-control shadow-none">
                      <option value="">Todos</option>
                      @foreach ($cursos as $curso)
                        <option value="{{$curso->id}}" {{ request('curso') == $curso->id ? 'selected' : '' }}>{{$curso->curso}} </option>
                      @endforeach
                    </select>
                  </div>

                   <div class="btn-group mb-1">
                    <input type="search" name="search" class="form-control shadow-none" value="{{request('search')}}" placeholder="Pesquisar nome ou documento">
                    <button type="submit" class="btn btn-outline-success bi bi-search shadow-none"> </button>
                  </div>

                </form>
              </section>

                <table class="table table-striped table-hover table-primary table-sm table-bordered">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Curso</th>
                            <th>Cadastrado em</th>
                            <th>Actulizado em</th>
                            <th>Criado por </th>
                            <th>Actulizado por</th>
                        </tr>
                    </thead>

                    <tbody>


                        @forelse ($alunos as $key => $aluno)
                            <tr class="text-center">
                                <td class="text-center">{{ ++$key }}</td>
                                <td class="text-center">{{ $aluno->nome }}</td>
                                <td class="text-center">{{ $aluno->email }}</td>
                                <td class="text-center">{{ $aluno->curso }}</td>
                                <td class="text-center">{{ $aluno->criado_em }}</td>
                                <td class="text-center">{{ $aluno->actualizado_em??"Vazio"}}</td>
                                <td class="text-center">{{ $aluno->criado_por??"Ninguém" }}</td>
                                <td class="text-center">{{ $aluno->actualizado_por??"Ninguém" }}</td>
                            </tr>
                        @empty

                             <tr>
                        <td colspan="100">
                            <div class="alert alert-warnin text-center fw-bolder">
                                Nenhum registro encontrado
                            </div>
                        </td>
                    </tr>
                        @endforelse


                    </tbody>
                </table>


                <section>
                  {{$alunos->links()}}
                </section>

            </div>



            <div class="col-12 col-md-10 mb-4 my-md-5">
                <div id="DashboardChart"></div>
            </div>
        </section>

        <script>
            window.onload = function() {

                var options = {
                    chart: {
                        type: 'donut',
                        height: 350
                    },

                    series: @json($series),

                    labels: @json($labels),

                    responsive: [{
                        breakpoint: 768,
                        options: {
                            chart: {
                                width: '100%'
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }]
                };

                var chart = new ApexCharts(document.querySelector("#DashboardChart"), options);
                chart.render();
            };
        </script>
    </section>
@endsection
