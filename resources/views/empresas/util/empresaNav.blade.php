<section class="row bg-stiandressa-secondary px-3 ps-md-5 d-none d-md-block">
    <nav class=" py-2 ps-md-5">
        <a href="{{route('empresas')}}" class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{Route::is("empresas") ? "active" : ""}}">Empresas</a> 
        |
       <a href="{{route('cadastro_empresa')}}" class="text-decoration-none btn btn-outline-primary shadow-none btn-sm {{Route::is("cadastro_empresa") ? "active" : ""}}">Cadastar nova empresa</a> 
       

        @if ($empresa??false)
         |
            <a href="#" class="text-decoration-none btn btn-outline-primary shadow-none btn-sm active">Editar empresa</a> 
        
        @endif
        
    </nav>
</section>
