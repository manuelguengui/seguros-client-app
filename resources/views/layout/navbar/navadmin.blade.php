<div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">


            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{route('task')}}">Tarefa</a>
        </li>


        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{Request::is('student')? 'active': ''}} {{ Request::is('create')? 'active':''}}" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                Aluno
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{route('student.index')}}">Alunos</a></li>
                <li><a class="dropdown-item" href="{{route('student.create')}}">Cadastro</a></li>
                <li><a class="dropdown-item" href="#">documentos</a></li>
            </ul>
        </li>


        <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
 


    </ul>

    <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
        <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
    </form>

    <ul class="navbar-nav ms-5 d-none d-md-block">
         <li class="nav-item ms-auto">
          <a class="nav-link {{Request::is('login')? 'active': ''}}" href="{{route('login')}}">Login</a>
        </li>
    </ul>

</div>
