@extends('layout.app')
@section('app')
    @include('util.dashboardNav')
    <h2 class="mt-2 mb-3 text-primary">Dashboard</h2>

    <section class="container-fluid p-0 m-0">
        <div class="row">

            {{-- Gráfico de Barras --}}
            <div class="col-12 col-lg-8 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Sinistros por Empresa/Mês</h5>
                    </div>

                    <div class="card-body">
                        <div id="graficoBarra"></div>
                    </div>
                </div>
            </div>

            {{-- Gráfico Pizza --}}
            <div class="col-12 col-lg-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Estado dos Sinistros</h5>
                    </div>

                    <div class="card-body">
                        <div id="graficoPizza"></div>
                    </div>
                </div>
            </div>

        </div>


    </section>


    <script>
        window.onload = function() {
            var optionsBar = {

                chart: {
                    type: 'bar',
                    height: 400
                },

                series: @json($series),

                xaxis: {
                    categories: @json(array_values($meses))
                },

                plotOptions: {
                    bar: {
                        borderRadius: 0,
                        horizontal: false
                    }
                },

                dataLabels: {
                    enabled: false
                }
            };

            var chartBar = new ApexCharts(
                document.querySelector("#graficoBarra"),
                optionsBar
            );

            chartBar.render();




            var optionsPizza = {

                chart: {
                    type: 'pie',
                    height: 350
                },

                series: [
                    {{ $activos }},
                    {{ $inactivos }}
                ],

                labels: [
                    'Concluidos',
                    'Pendentes'
                ],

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

            var chartPizza = new ApexCharts(
                document.querySelector("#graficoPizza"),
                optionsPizza
            );

            chartPizza.render();
        }
    </script>
@endsection
