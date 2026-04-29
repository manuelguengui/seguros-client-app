<div class="row">
    <div class="my-2 my-sm-2 col-12  col-md-5">
        <div>
            <label for="curso" class="form-label m-0">Curso</label>
            <select name="curso" id="curso" class="form-control shadow-none" required>
                <option value="">Nenhum curso selecionado</option>

                {{-- @foreach ($cursos as $curso) --}}
                    <option value="{{ $curso->id??"" }}">{{ $curso->curso??"" }}</option>
                {{-- @endforeach --}}
            </select>
        </div>
    </div>

    <div class="my-2 my-sm-2 col-12  col-md-auto">
        <div>
            <label for="periodo" class="form-label m-0">Periodo</label>
            <select name="periodo" id="periodo" class="form-control shadow-none">
                <option>Nenhum periodo selecionado</option>
                {{-- @foreach ($periodos as $periodo) --}}
                    <option value="{{ $periodo->id??"" }}">{{ $periodo->periodo??"" }}</option>
                {{-- @endforeach --}}
            </select>
        </div>
    </div>

    <div class="my-2 my-sm-2 col-12  col-md-auto">
        <div>
            <label for="date" class="form-label m-0">Data de inicio</label>
            <input type="date" name="date" id="date" class="form-control shadow-none">
        </div>
    </div>

</div>

<div class="row mt-md-3">

    <div class="my-2 my-sm-2 col-12 col-md-8">
        <div>
            <label for="description">Descrição</label>
            <textarea name="final_classification" name="description" id="description" class="form-control shadow-none"> </textarea>
        </div>
    </div>

    <div class="my-2 my-sm-2 col-12 col-sm-12 col-md-4">
        <div>
            <label class="form-label">Metodo de pagamento</label>
            <div>
                <label for="money"><input type="radio" name="payment_method" checked id="money" value="money"
                        class="form-check-input shadow-none">
                    Dinheiro</label>

                <label for="card"><input type="radio" name="payment_method" id="card" value="card"
                        class="form-check-input shadow-none">
                    Cartão</label>
            </div>
        </div>
    </div>

</div>


{{-- <script>
    // const options = document.getElementById("periodo");
    const curso = document.getElementById("curso");

    curso.addEventListener("change", get_periodo);
    let options = `<option value="">Nenhum periodo selecionado</option>`;

    function get_periodo() {
        let url = "{{ route('aluno.get_curso_periodo', ':id')}}";
        url = url.replace(':id', curso.value)
        fetch(url)
            .then(response => response.json())
            .then(data => {
                
                data.forEach(periodo => {
                    options += `<option value="${periodo.id}">${periodo.periodo}</option>`;
                });
                document.getElementById("periodo").innerHTML = options;
            })
            .catch(error => {
                console.error('Erro:', error);
            });
    }
</script> --}}
