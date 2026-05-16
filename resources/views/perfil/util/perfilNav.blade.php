<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{ route('usuarios') }}" class="shadow-none text-decoration-none  btn btn-outline-primary btn-sm {{Route::is("usuarios") ? "active" : ""}}">Usuários</a> 
        |
        <a href="{{ route('cadastro_usuarios') }}" class="text-decoration-none btn btn-outline-primary btn-sm shadow-none {{Route::is("cadastro_usuarios") ? "active" : ""}}">Cadastrar usuário</a>

        @if ($user??false)
        |
           <a href="#" class="text-decoration-none btn btn-outline-primary btn-sm shadow-none active">Editar usuário</a> 
        @endif
        

        
    </nav>
</section>
