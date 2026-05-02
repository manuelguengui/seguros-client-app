<div class="col-1 bg-stiandressa-secondary flex-shrink-2 text-dark text-center d-none d-md-block" style="width: 80px;"
    style="height: 100vh; overflow-y: auto;">
    <nav class="nav ">
        <ul class="list-unstyled">
            <li class="nav-item text-center">
                <a href="{{ route('dashboard') }}" class="text-decoration-none text-dark">
                    <i class="bi bi-house-dash-fill fs-4"></i> <br>
                    <small>Dashboard</small>
                </a>
            </li>
            -----
            <li class="nav-item text-center">
                <a href="{{ route('curso') }}" class="text-decoration-none text-dark">
                    <i class="bi bi-journal-arrow-up fs-4"></i> <br>
                    <small>Cursos</small>
                </a>
            </li>
            -----
            <li class="nav-item text-center">
                <a href="{{ route('tarefa') }}" class="text-decoration-none text-dark">
                    <i class="bi bi-list-task fs-4"></i> <br>
                    <small>Tarefas</small>
                </a>
            </li>
            -----
            <li class="nav-item text-center">
                <a href="{{route('user')}}" class="text-decoration-none text-dark">
                <i class="bi bi-people fs-4"></i> <br>
                <small>Usuários</small>
                </a>
            </li>
            -----
            <li class="nav-item text-center">
                <a href="{{route('user')}}" class="text-decoration-none text-dark">
                <i class="bi bi-file-earmark-pdf-fill fs-4"></i> <br>
                <small>Docu</small>
                </a>
            </li>
        </ul>
    </nav>
</div>
