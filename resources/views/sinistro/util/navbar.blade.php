@session('empresa')
<section class="row bg-primary px-3 ps-md-5 d-none d-md-block text-end">
    <nav class=" py-2 ps-md-5">
        <a href="{{route("reportar")}}" class="shadow-none text-decoration-none  btn btn-outline-light btn-sm {{Route::is("reportar") ? "active" : ""}}">Reportar sinistro</a> 

    </nav>
</section>
@endsession
  

