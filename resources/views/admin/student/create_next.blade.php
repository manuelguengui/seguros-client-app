@extends('layout.app')
@section('content')
    <section class="container">

        <form action="{{ route('student.store') }}" id="store" method="POST" enctype="multipart/form-data">
            <h3>Cadastro de Aluno</h3>
            <p>Dados da Formação</p>

            <div>
                <p class="mb-0"> <strong>Nome do aluno</strong> : {{ $user->name }} </p>
                <p> <strong>Documento de Identificação</strong> : {{ $user->doc }} </p>
            </div>
            <div class="row mb-1 mb-md-3">
                <div class="col-12 col-sm-10 col-md-4">
                    <label for="photo"><strong>Photo</strong> do estudante(Opcional)</label>
                    <input type="file" name="photo" id="photo" class="form-control shadow-none" accept="image/*">
                    @error('photo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-12 col-sm-10 col-md-4">
                    <label for="doc_pdf">Carrega doc.identificação (PDF)</label>
                    <input type="file" name="doc_pdf" id="doc_pdf" class="form-control shadow-none" accept=".pdf">
                    @error('doc_pdf')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div>
                        <label for="course" class="form-label m-0">Curso</label>
                        <select name="course" id="course" class="form-control shadow-none" required>
                            <option value="">Nenhum curso selecionado</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-4 col-sm-2 col-md-2">
                    <div>
                        <label for="shift" class="form-label m-0">Periodo</label>
                        <select name="shift" id="shift" class="form-control shadow-none">
                            <option value="Manhã">Manhã</option>
                            <option value="Tarde">Tarde</option>
                            <option value="Noite">Noite</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div>
                        <label for="date" class="form-label m-0">Data de inicio</label>
                        <input type="date" name="date" id="date" class="form-control shadow-none">
                    </div>
                </div>

            </div>

            <div class="row mt-md-3">

                <div class="col-12 col-sm-12 col-md-4">
                    <div>
                        <label for="description">Descrição</label>
                        <textarea name="final_classification" name="description" id="description" class="form-control shadow-none"> </textarea>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-4">
                    <div>
                        <label class="form-label">Metodo de pagamento</label>
                        <div>
                            <label for="money"><input type="radio" name="payment_method" checked id="money"
                                    value="money" class="form-check-input shadow-none">
                                Dinheiro</label>

                            <label for="card"><input type="radio" name="payment_method" id="card" value="card"
                                    class="form-check-input shadow-none">
                                Cartão</label>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-md-3">
                    <label for="agreement"><input type="checkbox" name="agreement" id="agreement"
                            class="form-check-input shadow-none"> Com pagamento da primeira mensalidade!!!</label>
                </div>
            </div>

            <div class="visually-hidden">
                @include('util.create')
            </div>


        </form>
        <form action="{{ route('student.create_prev') }}" id="prev" method="POST">
            @csrf

            <div class="visually-hidden">
                @include('util.create')
            </div>

        </form>


        <div class="mt-3 d-flex justify-content-between">
            <input type="submit" value="Voltar" form="prev" class="btn btn-warning shadow-none">

            <input type="submit" form="store" value="Finalizar cadastro" class="btn btn-primary shadow-none ms-auto">
        </div>




    </section>
@endsection
