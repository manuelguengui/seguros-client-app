@extends('layout.app')
@section('content')
    <section>
      <section class="row ">
      
        <div class="col-4 col-md-2">
            <figure>
                <img src="{{ asset('user/user.png') }}" alt="" class="img-fluid img-thumbnail rounded-circle">
            </figure>
        </div>


        <div class="col-12 col-md-9">
            <p class="text-end"><a href="">Editar</a> informações pessoais</p>
            <h5> Manuel Francisco Guengui</h5>
            <h6 class="m-0"><i class="fa fa-user me-2"></i> Aluno </h6>
            <div class="m-0">
                <span><i class="fa fa-genderless me-2"></i> M</span>
                <span><i class="fa fa-birthday-cake ms-2 me-1"></i> 12/12/ 2000</span>
                <span><i class=" ms-2 me-1"></i> 1.74m</span>
                <span><i class=" ms-2 me-1"></i> Solteiro</span>
            </div>
            <div class="m-0">
                <span><i class="fa fa-address-card me-2"></i> 64678790080LA077</span>
                <span><i class=" ms-2 me-1">válido até</i> 12/12/ 2000</span>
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
                <i class="fa fa-address-book me-2"></i><a href="http://mailto"
                    class="text-decoration-none">manuelguenguii@gmail.com</a>
                <ul class="list-unstyled ">
                    <li class=""> <i class="fa fa-phone me-2"></i> <a href="" class="text-decoration-none">942
                            520 043</a> </li>
                    <li class=""> <i class="fa fa-phone me-2"></i> <a href="" class="text-decoration-none">942
                            520 043</a> </li>
                </ul>
            </div>

            <div>
                <div>
                    <span class="h5 mb-2"># dados pessois & Localização</span>
                    <a href="">Editar</a>
                </div>
                <div>
                    <p class="m-0">Natual de: </p>
                    <p class="m-0">Provincia de: </p>
                    <p class="m-0">Residencia: </p>
                </div>
            </div>



        </div>
    </section>
    </section>
@endsection
