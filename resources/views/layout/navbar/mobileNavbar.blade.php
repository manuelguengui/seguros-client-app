<div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0  ">


        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">Dashboard</a>
        </li>




        {{-- Curso rota --}}

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Curso
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('curso') }}">Curso Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ route('curso.create') }}">Cadastrar novo curso</a></li>
            </ul>
        </li>



        {{-- Tarefas  rota --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Tarefa
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('tarefa') }}">Tarefa Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ route('create.tarefa') }}">Criar nova tarefa</a></li>
            </ul>
        </li>




        {{-- Usuário rotas --}}

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Usuário
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('user') }}">Curso Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ route('aluno') }}">Alunos</a></li>
                <li><a class="dropdown-item" href="{{ route('formadors') }}">Formadores</a></li>
                <li><a class="dropdown-item" href="{{ route('funcionario') }}">Funcionários</a></li>
                <li><a class="dropdown-item" href="{{ route('funcionario') }}">Cadastrar usuário</a></li>
            </ul>
        </li>


        {{-- Documento --}}
        <li class="nav-item dropdown">
            <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Documento
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="">Certificados</a></li>
            </ul>
        </li>




    </ul>

</div>
