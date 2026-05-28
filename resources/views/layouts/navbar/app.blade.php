<header>
 
    <nav class="navbar navbar-expand-lg fixed-top navbar-light shadow-sm py-2">
        <div class="container px-4">

            <!-- LOGO -->
            <a class="navbar-brand d-flex align-items-center fw-bold fs-4" href="{{ route('home') }}">
                <img src="https://globalseguros.is-great.org/public/logo.png" alt="{{ config('app.name') }}"
                    width="102">
            </a>

            <!-- TOGGLER -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- CONTEÚDO -->
            <div class="collapse navbar-collapse" id="navbarContent">

                <!-- MENU CENTRAL -->
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('home') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                            href="{{ route('home') }}">
                            Início
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('informacao') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                            href="{{ route('informacao') }}">
                            Informação
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('sobre') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                            href="{{ route('sobre') }}">
                            Sobre
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('contacto') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                            href="{{ route('contacto') }}">
                            Contactos
                        </a>
                    </li>
                    @session('empresa')
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('sinistros') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                                href="{{ route('sinistros') }}">
                                Sinistros
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('seguro') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                                href="{{ route('seguro') }}">
                                Agendarmento
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('apolice') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                                href="{{ route('apolice') }}">
                                Apolice
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 rounded-pill {{ Route::is('alterar_palavra_passe') ? 'active bg-primary text-white fw-semibold shadow-sm' : 'text-secondary' }}"
                                href="{{ route('alterar_palavra_passe') }}">
                                Alterar palavra-passe
                            </a>
                        </li>
                    @endsession


                </ul>

                <!-- LADO DIREITO -->
                <div class="d-flex align-items-center gap-3">


                    @if (!session()->has('empresa'))
                        <button class="btn btn-primary btn-login shadow-none rounded-pill px-4 py-2 fw-semibold"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight">
                            Entrar
                        </button>
                    @endif


                    @session('empresa')
                        <div class="d-flex align-items-center gap-3 bg-light px-3 py-1 rounded-pill">
                            <img src="https://globalseguros.is-great.org/public/empresa/{{(session("empresa")->logo??"user.png")}}" class="rounded-circle border border-2 user-avatar" width="35"
                                height="35" title="{{ session('empresa')->empresa??"" }}">

                            <a class="btn btn-link text-danger text-decoration-none p-0 fw-medium"
                                href="{{ route('sair') }}" style="font-size: 0.85rem;">
                                Sair
                            </a>
                        </div>
                    @endsession

                </div>

            </div>
        </div>
    </nav>
</header>

