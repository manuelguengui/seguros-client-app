<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{ route('curso') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("curso") ? "active" : ""}}">Cursos</a> |
        <a href="{{ route('curso.create') }}" class="text-decoration-none btn btn-outline-primary btn-sm {{Route::is("curso.create") ? "active" : ""}}">Cadastrar curso</a>
    </nav>
</section>
