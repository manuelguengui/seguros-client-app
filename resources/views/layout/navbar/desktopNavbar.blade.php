<div class="col-1 bg-stiandressa-secondary flex-shrink-2 text-dark text-center d-none d-md-block" style="width: 80px;"
    style="height: 100vh; overflow-y: auto;">
    <nav class="nav ">
        <ul class="list-unstyled">
            <li class="nav-item text-center">
                <a href="{{route('dashboard')}}" class="text-decoration-none text-dark">
                    <i class="bi bi-house-dash-fill fs-4"></i> <br>
                    <small>Dashboard</small>
                </a>
            </li>
            -----
            <li class="nav-item text-center">
                <a href="{{route('seguro')}}" class="text-decoration-none text-dark">
                   <i class="bi bi-shield-lock  fs-4"></i> <br>
                    <small>Seguros</small>
                </a>
            </li>

            -----
            <li class="nav-item text-center">
                <a href="{{route('empresas')}}" class="text-decoration-none text-dark">
                   <i class="bi bi-buildings fs-4"></i> <br>
                    <small>Empresas</small>
                </a>
            </li>
            
            -----
            <li class="nav-item text-center">
                <a href="{{route('usuarios')}}" class="text-decoration-none text-dark">
                <i class="bi bi-people fs-4"></i> <br>
                <small>Usuários</small>
                </a>
            </li>

            <li class="nav-item text-center mt-5">
                <a href="{{route('usuarios')}}" class="text-decoration-none text-dark">
                <i class="bi bi-user fs-4"></i> <br>
                <small>perfil</small>
                </a>
            </li>
            {{-- ----- --}}
            {{-- <li class="nav-item text-center">
                <a href="" class="text-decoration-none text-dark">
                <i class="bi bi-file-earmark-pdf-fill "></i> <br>
                <small>Docu</small>
                </a>
            </li> --}}
        </ul>
    </nav>
</div>
