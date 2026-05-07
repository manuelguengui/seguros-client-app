<section id="informacao_curso" class="mt-3">
    <h6>Informação da formação</h6>
    <section class="row">

        <div class="col-12 col-md-4 col-lg-4 col-xl col-xxl mt-2 mt-md-3 px-1">
            <label for="curso" class="form-label m-0">Selecione curso:</label>
            <select name="curso" id="curso" class="form-control shadow-none">
                @foreach ($cursos as $curso)

                    <option value="{{ $curso->id }}">{{ $curso->curso }}</option>
                @endforeach
            </select>
            @error('curso')
                <span>{{ $message }}</span>
            @enderror
        </div>

        <div class="col-12 col-md-4 col-lg-4 col-xl col-xxl mt-2 mt-md-3">
            <section class="row">
                <div class="col-6 col-md-5 px-1">
                    <label for="periodo" class="form-label m-0">Selecione perido:</label>
                    <select name="periodo" id="periodo" class="form-control shadow-none">
                        @foreach (config('CursoTable.PERIODO') as $periodo)
                            <option value="{{ $periodo }}">{{ $periodo }}</option>
                        @endforeach
                    </select>
                    @error('periodo')
                        <span>{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-6 col-md-5 px-1" id="data_inicio">
                    <label for="data_inicio" class="form-label m-0">Data de inicio:</label>
                    <input type="date" name="data_inicio" class="form-control shadow-none">
                    @error('data_inicio')
                        <span>{{ $message }}</span>
                    @enderror
                </div>
            </section>
        </div>




    </section>



</section>
