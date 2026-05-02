<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{ route('user.get_users') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("user.get_users") ? "active" : ""}}">Todos</a> 
        |
        <a href="{{ route('curso.create') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("curso.create") ? "active" : ""}}">Alunos</a>

        |
        <a href="{{ route('curso.create') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("curso.create") ? "active" : ""}}">Formadores</a>

        |
        <a href="{{ route('curso.create') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("curso.create") ? "active" : ""}}">Funcionários internos</a>
    </nav>
</section>
