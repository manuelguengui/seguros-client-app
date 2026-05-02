<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{ route('tarefa') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("tarefa") ? "active" : ""}}">Tarefas</a> |

        <a href="{{ route('create.tarefa') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("create.tarefa") ? "active" : ""}}">Cadastrar tarefa</a>
    </nav>
</section>
