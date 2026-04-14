<div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">


        <li class="nav-item">
            <a class="nav-link active {{Auth::id()?'':'disabled'}}" aria-current="page" href="{{ route('dashboard') }}">Dashboard</a>
        </li>


        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{Auth::id()?'':'disabled'}} {{ Request::is('student') ? 'active' : '' }} {{ Request::is('create') ? 'active' : '' }}"
                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Aluno
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item {{Auth::id()?'':'disabled'}}" href="">Alunos</a></li>
                <li><a class="dropdown-item {{Auth::id()?'':'disabled'}}" href="{{route('aluno.cadastro')}}">Cadastrar aluno</a></li>
                <li><a class="dropdown-item {{Auth::id()?'':'disabled'}}" href="#">documentos</a></li>
            </ul>
        </li>



    </ul>

    <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" {{Auth::id()?'':'disabled'}} aria-label="Search" />
        <button class="btn btn-outline-light" {{Auth::id()?'':'disabled'}} type="submit"><i class="bi bi-search"></i></button>
    </form>
   @include('layout.navbar.auth')

</div>
