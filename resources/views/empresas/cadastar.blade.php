@extends('layout.app')
@section('app')
    @include('empresas.util.empresaNav')
    @if ($empresa ?? false)
        <h4 class="text-primary text-center text-md-start">Editar</h4>
    @else
        <h4 class="text-primary text-center text-md-start">Cadastrar</h4>
    @endif




    <form action="{{ $empresa ?? false ? route('actualizar_empresa', $empresa->id) : route('cadastrar_empresa') }}"
        method="POST" enctype="multipart/form-data">
        @if ($empresa ?? false)
            @method('put')
        @endif

        @csrf

        <section class="row">
            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control shadow-none"
                    placeholder="Nome da empresa" value="{{ $empresa->empresa ?? old('nome') }}">
                @error('nome')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="nif">N.I.F</label>
                <input type="text" name="nif" id="nif" class="form-control shadow-none"
                    placeholder="N.I.F da empresa" value="{{ $empresa->nif ?? old('nif') }}">
                @error('nif')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" class="form-control shadow-none"
                    placeholder="Endereço de email" value="{{ $empresa->email ?? old('email') }}">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" id="telefone" class="form-control shadow-none"
                    placeholder="Contacto da empresa" value="{{ $empresa->telefone ?? old('telefone') }}">
                @error('telefone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="endereco">Endereço</label>
                <input type="text" name="endereco" id="endereco" class="form-control shadow-none"
                    placeholder="Localização de empresa" value="{{ $empresa->endereco ?? old('endereco') }}">
                @error('endereco')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="logotipo">Carregar logotipo da empresa</label>
                <input type="file" name="logotipo" id="logotipo" class="form-control shadow-none">
                @error('logotipo')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 col-md-4 form-group my-1 my-md-2">
                <label for="logotipo">Seguro</label>

                <select name="seguro" id="seguro" class="form-control shadow-none">
                    <option value="">Selecione um seguro</option>
                    @foreach ($seguros as $seguro)
                        <option value="{{ $seguro->id??old('seguro') }}" {{ ($seguro->id??old('seguro')) == $seguro->id ? 'selected' : '' }}>
                            {{ $seguro->seguro ?? old('seguro')}}
                        </option>
                    @endforeach
                </select>

                @error('seguro')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 my-1 my-md-2">

                <ul class="list-unstyled ps-md-4">
                    @foreach ($coberturas as $cobertura)
                        <li>
                            <label for="{{ $cobertura->id??"" }}" class="form-check-label">
                                <input type="checkbox" name="coberturas[]" id="{{ $cobertura->id??"" }}"
                                    value="{{ $cobertura->id??old("coberturas[$cobertura->id]") }}" class="form-check-input">
                                <strong>{{ $cobertura->cobertura ?? 'erro na exibição da desta cobertura' }} </strong>
                            </label> <i class="ms-md-3 bi bi-info-circle-fill fs-5"></i> <br>
                        </li>
                    @endforeach
                </ul>


            </div>


        </section>

        <div class="row justify-content-end">
            <div class="col-12 col-md-1">
                @if ($empresa ?? false)
                    <input type="submit" value="Actualizar" class="btn btn-success w-100 shadow-none">
                @else
                    <input type="submit" value="Cadastrar" class="btn btn-primary w-100 shadow-none">
                @endif
            </div>
        </div>

    </form>
@endsection
