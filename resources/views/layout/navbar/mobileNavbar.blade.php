<div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0  ">




        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Dashboard
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Pagina inicial</a></li>
                <li><a class="dropdown-item" href="{{ route('sinistros') }}">Sinistro</a></li>
                <li><a class="dropdown-item" href="{{ route('agendamentos') }}">Agentamentos</a></li>
            </ul>
        </li>



        {{-- Seguros --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Seguros
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('seguro') }}"> Dashboard Seguro</a></li>
                <li><a class="dropdown-item" href="{{ route('pagamentos') }}">Pagamento</a></li>
                <li><a class="dropdown-item" href="{{ route('coberturas') }}">Pagamentos</a></li>
                <li><a class="dropdown-item" href="{{ route('coberturas') }}">Cobertura</a></li>
                <hr>
                <li><a class="dropdown-item" href="{{ route('cadastro_seguro') }}">Cadastrar novo seguro</a></li>
                <li><a class="dropdown-item" href="{{ route('cadastro_cobertura') }}">Cadastrar nova Cubertura</a></li>

            </ul>
        </li>




        {{-- Empresa rotas --}}

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Empresas
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('empresas') }}">Empresas</a></li>
                <li><a class="dropdown-item" href="{{ route('cadastro_empresa') }}">Cadastrar nova empresa</a></li>

            </ul>
        </li>


        {{-- Usuario --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Usuário
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('usuarios') }}">Usuários</a></li>
                <li><a class="dropdown-item" href="{{ route('cadastro_usuarios') }}">Usuário</a></li>

            </ul>
        </li>


    </ul>

</div>
