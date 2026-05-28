@extends("layouts.app")
@section("app")

 
 <section class="container-fluid">
        <h4 class="text-primary mb-3 mt-1">Perfil</h4>

        <form action="{{route('actualizar_palavra_passe')}}" method="POST">
          @method('PUT')
          @csrf

            <section class="row">
                <div class="col-12 col-md-4">
                    <div class="form-group mt-1 mt-md-2">
                        <label for="password">Palavra-passe antiga</label>
                        <input type="password" name="password" id="password" class="form-control shadow-none">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mt-1 mt-md-2">
                        <label for="nova_password">Palavra-passe nova</label>
                        <input type="password" name="nova_password" id="nova_password" class="form-control shadow-none">
                        @error('nova_password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mt-1 mt-md-2">
                        <label for="confir_nova_password">Confirma nova Palavra-passe</label>
                        <input type="password" name="confir_nova_password" id="confir_nova_password" class="form-control shadow-none">
                        @error('confir_nova_password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                      <input type="submit" value="Actualizar" class="btn btn-primary shadow-none my-1 my-md-2">
                    </div>
                </div>
            </section>



        </form>


    </section>
@endsection