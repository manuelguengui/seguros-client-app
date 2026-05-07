<section id="informacao_pessoal">
    <h6>Informaões Pessoais</h6>

    <section class="row align-items-start">
        <div class="col-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4 mt-2 mt-md-3 px-1">
            <label for="nome" class="form-label m-0">Nome:</label>
            <input type="text" name="nome" class="form-control shadow-none" placeholder="Nome completo">
            @error('nome')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-4 col-lg-3 col-xl-4 col-xxl-4 mt-2 mt-md-3 px-1">
            <label for="email" class="form-label m-0">Email: </label>
            <input type="email" name="email" class="form-control shadow-none" placeholder="Endereço de email">
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-2 col-lg col-xl col-xxl mt-2 mt-md-3 px-1">
            <label for="tel" class="form-label m-0">Telefone:</label>
            <input type="tel" name="tel" class="form-control shadow-none"
                placeholder="Número de telefone principal">
            @error('tel')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-2 col-lg col-xl col-xxl mt-2 mt-md-3 px-1">
            <label for="tel_op" class="form-label m-0">Telefone:</label>
            <input type="tel" name="tel_op" class="form-control shadow-none"
                placeholder="Número de telefone opcional">
            @error('tel_op')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-4 col-lg-4 col-xl col-xxl mt-md-2 mt-2 mt-md-0 pt-md-4">
            <section class="row pt-md-2">
                <div class="col px-1 me-0 me-md-1">
                    <select name="sexo" id="" class="form-control shadow-none">
                        <option value="">Seleciona sexo</option>
                        @foreach (config('UserTable.SEXO') as $sexo)
                            <option value="{{ $sexo }}">{{ $sexo }}</option>
                        @endforeach
                    </select>

                    @error('sexo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col px-1 me-0 me-md-1">
                    <select name="doc" id="doc" class="form-control shadow-none">
                        <option value="">Doc. Identificação</option>
                        @foreach (config('UserTable.DOC_IDENTFICACAO') as $doc)
                            <option value="{{ $doc }}">{{ $doc }}</option>
                        @endforeach
                    </select>

                    @error('doc')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </section>
        </div>

        <div class="col-12 col-md-4 col-lg-4 col-xl-3 col-xxl-2 mt-2 mt-md-3 px-1">
            <label for="doc_num" class="form-label m-0">N° Documento:</label>
            <input type="text" name="doc_num" class="form-control shadow-none"
                placeholder="N° do documento de identificação">
            @error('doc_num')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-2 col-lg-2 col-xl-2 col-xxl-2 mt-2 mt-md-3 px-1">
            <label for="data_nascimento" class="form-label m-0">Data de nascimento:</label>
            <input type="date" name="data_nascimento" class="form-control shadow-none">
            @error('data_nascimento')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-4 col-lg-3 col-xl-3 col-xxl-3 mt-2 mt-md-3 px-1">
            <label for="user" class="form-label m-0">Selecione cargo:</label>
            <select name="user" id="user" class="form-control shadow-none">
                <option value="">Selecione usuário</option>
                @foreach (config('UserTable.USUARIO') as $user)
                    <option value="{{ $user }}">{{ $user }}</option>
                @endforeach
            </select>
            @error('user')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-3 mt-2 mt-md-3 px-1">
            <label for="foto" class="form-label m-0">Foto do perfil:</label>
            <input type="file" name="foto" class="form-control shadow-none" placeholder="Residência actual">
            @error('foto')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-4 col-lg col-xl col-xxl mt-2 mt-md-3 px-1">
            <label for="residencia" class="form-label m-0">Residência:</label>
            <input type="text" name="residencia" class="form-control shadow-none" placeholder="Residência actual">
            @error('residencia')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>


    </section>
</section>
