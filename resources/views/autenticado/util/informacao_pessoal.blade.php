<section>
    @csrf
    <div class="row mt-md-2">
        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-5 col-lg-5">
            <div>
                <label for="nome" class="form-label m-0">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control shadow-none" min="2" max="255" value="{{$user->nome?? old('nome')}}"
                    placeholder="Nome Completo" required>
                @error('nome')
                    <span class="text-danger"><i><small>{{ $message }}</small></i></span>
                @enderror
            </div>
        </div>

        <div class="my-1 my-sm-2 col-12 col-sm-3 col-md">
            <div>
                <label for="documento_de_identidade" class="form-label m-0">N°.doc.Identificação</label>
                <input type="text" name="documento_de_identidade" id="documento_de_identidade" value="{{$user->documento_de_identidade?? old('documento_de_identidade')}}" required max="50" class="form-control shadow-none"
                    placeholder="Cêdula/B.I/Passaport" required>
                @error('documento_de_identidade')
                    <span class="text-danger"><i><small>{{ $message }}</small></i></span>
                @enderror
            </div>
        </div>

        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-3 col-lg">
            <div class="text-center">
                <label for="foto" style="cursor: pointer">
                    <img src="{{url('storage/users/default.png')}}" class="img-fluid img-thumbnail rounded-circle d-none d-md-block" width="130">
                </label>
            </div>
            <label for="foto" class="d-md-none">Foto do perfil</label>
                <input type="file" name="foto" id="foto" class="form-control shadow-none">
        </div>

             @include('autenticado.util.contact')    

    </div>

    <div class="row mt-1 mt-md-2">
        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-3 col-lg">
            <div>
                <label for="naturalidade" class="form-label m-0">Naturalidade (opcional)</label>
                <input type="text" value="{{$user->naturalidade?? old('naturalidade')}}" max="100" name="naturalidade" id="naturalidade" class="form-control shadow-none"
                    placeholder="">
                     @error('naturalidade')
                <span class="text-danger"><i><small>{{$message}}</small></i></span>
            @enderror

            </div>
        </div>


        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-3 col-lg-4">
            <div>
                <label for="provincia" class="form-label m-0">Provincia (opcional)</label>
                <input type="text" name="provincia" value="{{$user->provincia?? old('provincia')}}" max="100" id="provincia" class="form-control shadow-none">
                @error('provincia')
                <span class="text-danger"><i><small>{{$message}}</small></i></span>
            @enderror
            </div>
        </div>

        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="data_de_nascimento" class="form-label m-0 text-nowrap">Data de nascimento (opcional)</label>
                <input type="date" name="data_de_nascimento" value="{{$user->data_de_nascimento?? old('data_de_nascimento')}}" id="data_de_nascimento" class="form-control shadow-none">
                @error('data_de_nascimento')
                    <span class="text-danger"><i><small>{{ $message }}</small></i></span>
                @enderror
            </div>
        </div>

        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="sexo" class="form-label m-0">Género</label>
                <select name="sexo" id="sexo" class="form-control shadow-none">
                    @foreach (config('Const.SEXO') as $key => $value)
                        <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="estada_civil" class="form-label m-0">Estado cívil</label>
                <select name="estada_civil" id="estada_civil" class="form-control shadow-none" required>
                    @foreach (config('Const.ESTADO_CIVIL') as $value)
                        <option value="{{$value}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="my-1 my-sm-2 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="altura" class="form-label m-0">Altura(opcional)</label>
                <input type="number" name="altura" value="{{$user->altura??old('altura')}}" id="altura" class="form-control shadow-none">
 @error('altura')
                <span class="text-danger"><i><small>{{ $message }}</small></i></span>
            @enderror
            </div>
        </div>

    </div>

   

    <div class="row mt-1 mt-md-2">
        <div class="my-1 my-sm-2 col-12 col-sm-3 col-md-3">
            <div>
                <label for="residencia" class="form-label m-0">Residência (Opcional)</label>
                <textarea type="text" name="residencia" id="residencia" cols="10" rows="3" class="form-control shadow-none"> {{$user->residencia??old('residencia')}} </textarea>
            </div>
        </div>

    </div>
</section>
