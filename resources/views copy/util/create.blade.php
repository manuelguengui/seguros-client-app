<section>
    @csrf
    <div class="row mt-md-2">
        <div class="my-1 col-12 col-sm-4 col-md-4 col-lg-4">
            <div>
                <label for="name" class="form-label m-0">Nome</label>
                <input type="text" name="name" id="name" class="form-control shadow-none" min="2" max="255" value="{{$user->name?? old('name')}}"
                    placeholder="Nome Completo" required>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="my-1 col-12 col-sm-3 col-md">
            <div>
                <label for="doc" class="form-label m-0">N°.Doc.Identificação</label>
                <input type="text" name="doc" id="doc" value="{{$user->doc?? old('doc')}}" required max="50" class="form-control shadow-none"
                    placeholder="Cêdula/B.I/Passaport" required>
                @error('doc')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="my-1 col-12 col-sm-4 col-md-3 col-lg">
            <div>
                <label for="validatedoc" class="form-label m-0">Doc. Valido0</label>
                <input type="date" name="validatedoc" id="validatedoc" required value="{{$user->validatedoc?? old('validatedoc')}}" class="form-control shadow-none">
                @error('validatedoc')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="my-1 col-12 col-sm-4 col-md-3 col-lg">
            <div>
                <label for="naturalness" class="form-label m-0">Naturalidade (opcional)</label>
                <input type="text" value="{{$user->naturalness?? old('naturalness')}}" max="100" name="naturalness" id="naturalness" class="form-control shadow-none"
                    placeholder="">
                     @error('naturalness')
                <span class="text-danger">{{$message}}</span>
            @enderror

            </div>
        </div>

    </div>

    <div class="row mt-1 mt-md-2">
        <div class="my-1 col-12 col-sm-4 col-md-3 col-lg-4">
            <div>
                <label for="province" class="form-label m-0">Provincia (opcional)</label>
                <input type="text" name="province" value="{{$user->province?? old('province')}}" max="100" id="province" class="form-control shadow-none">
                @error('province')
                <span class="text-danger">{{$message}}</span>
            @enderror
            </div>
        </div>

        <div class="my-1 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="born" class="form-label m-0 text-nowrap">Data de nascimento (opcional)</label>
                <input type="date" name="born" value="{{$user->born?? old('born')}}" id="born" class="form-control shadow-none">
                @error('born')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="my-1 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="gendle" class="form-label m-0">Género</label>
                <select name="gendle" id="gendle" class="form-control shadow-none">
                    <option value="M" {{ ($user->gendle?? old('gendle')) == 'M'? 'selected': '' }} >M</option>
                    <option value="F" {{ ($user->gendle?? old('gendle')) == 'F'? 'selected': '' }} >F</option>
                </select>
            </div>
        </div>

        <div class="my-1 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="marrystate" class="form-label m-0">Estado cívil</label>
                <select name="marrystate" id="marrystate" class="form-control shadow-none" required>
                    <option value="Solteiro(a)" {{ ($user->marrystate?? old('marrystate')) == 'Solteiro(a)'? 'selected': '' }} >Solteiro(a)</option>
                    <option value="Casado(a)"  {{ ($user->marrystate?? old('marrystate')) == 'Casado(a)'? 'selected': '' }}>Casado(a)</option>
                    <option value="Divorciado(a)" {{ ($user->marrystate?? old('marrystate')) == 'Divorciado(a)'? 'selected': '' }}>Divorciado(a)</option>
                    <option value="Viúvo(a)" {{ ($user->marrystate?? old('marrystate')) == 'Viúvo(a)'? 'selected': '' }}>Viúvo(a)</option>
                </select>
            </div>
        </div>

        <div class="my-1 col-12 col-sm-4 col-md-4 col-lg">
            <div>
                <label for="height" class="form-label m-0">Altura(opcional)</label>
                <input type="number" name="height" value="{{$user->height??old('height')}}" id="height" class="form-control shadow-none">
 @error('height')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            </div>
        </div>

    </div>

   

    <div class="row mt-1 mt-md-2">
        <div class="my-1 col-12 col-sm-3 col-md-3">
            <div>
                <label for="location" class="form-label m-0">Residência (Opcional)</label>
                <textarea type="text" name="location" id="location" cols="10" rows="3" class="form-control shadow-none"> {{$user->location??old('location')}} </textarea>
            </div>
        </div>
        <div class="w-100"></div>



        @include('util.contact')


    </div>
</section>
