<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{ route('user') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("user") ? "active" : ""}}">Todos</a> 
        |
        <a href="{{ route('aluno') }}" class="text-decoration-none btn btn-outline-primary btn-sm  {{Route::is("aluno") ? "active" : ""}}">Alunos</a>

        |
        <a href="{{ route('formadors') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("formadors") ? "active" : ""}}">Formadores</a>
        |
        <a href="{{ route('funcionario') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("funcionario") ? "active" : ""}}">Funcionário internos</a>
        |
        <a href="{{ route('user.create') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("user.create") ? "active" : ""}}">Cadastrar usuário</a>

        
    </nav>
</section>
