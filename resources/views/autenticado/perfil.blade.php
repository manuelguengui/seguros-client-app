@extends('layout.app')
@section('content')
    <section class="container">
      <section class="row mt-3">
      
        <div class="col-4 col-md-2">
            <figure>
                <img src="{{ $user->carregar_foto() }}" alt="" class="img-fluid img-thumbnail rounded-circle">
            </figure>
        </div>


        <div class="col-12 col-md-9">
            <p class="text-end"><a href="">Editar</a> informações pessoais</p>
            <h5> {{$user->nome?? ""}}</h5>
            <h6 class="m-0"><i class="fa fa-user me-2"></i> Aluno </h6>
            <div class="m-0">
                <span><i class="fa fa-genderless me-2"></i> </span>
                <span><i class="fa fa-birthday-cake ms-2 me-1"></i> {{$user->data_de_nascimento}}</span>
                <span><i class=" ms-2 me-1"></i> 1.74m</span>
                <span><i class=" ms-2 me-1"></i> Solteiro</span>
            </div>
            <div class="m-0">
                <span><i class="fa fa-address-card me-2"></i> {{$user->documento_de_identidade}}</span>
            </div>




        </div>
    </section>

    <section class="row">
        <div class="col-12 col-md-10">





            <div class="mb-3">
                <div>
                    <span class="h5 mb-2"># Contacto</span>
                    <a href="">Editar</a>
                </div>
                <i class="fa fa-address-book me-2"></i><a href="http://mailto:{{$user->email}}"
                    class="text-decoration-none">{{$user->email}}</a>
                <ul class="list-unstyled ">
                    <li class=""> <i class="fa fa-phone me-2"></i> <a href="" class="text-decoration-none">{{$user->telefone_opcional}}</a> </li>
                    <li class=""> <i class="fa fa-phone me-2"></i> <a href="" class="text-decoration-none">{{$user->telefone_opcional}}</a> </li>
                </ul>
            </div>

            <div>
                <div>
                    <span class="h5 mb-2"># dados pessois & Localização</span>
                    <a href="">Editar</a>
                </div>
                <div>
                    <p class="m-0">Natual de: {{$user->naturalidade}}</p>
                    <p class="m-0">Provincia de: {{$user->provincia}}</p>
                    <p class="m-0">Residencia: {{$user->residencio}}</p>
                </div>
            </div>



        </div>
    </section>
    </section>
@endsection
