<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{ route('dashboard') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('dashboard') ? 'active' : '' }}">Dashboard</a>
        |
        <a href="{{ route('sinistros') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('sinistros') ? 'active' : '' }}">Sinitros</a>
        |
        
        <a href="{{ route('agendamentos') }}"
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{ Route::is('agendamentos') ? 'active' : '' }}">Agendamentos</a>

        @if ($actualizar ?? false)
        <a href=""
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm active">Actualizar Seguro</a>
        @endif

        @if ($editar ?? false)
        <a href=""
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm active">Editar Pagamento</a>
        @endif

        @if ($agendamento ?? false)
        <a href=""
            class="text-decoration-none btn btn-outline-primary shadow-none btn-sm active">Editar Agendamento</a>
        @endif


    </nav>
</section>
