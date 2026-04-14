<div class="my-1 my-sm-2 col-12 col-sm-3 col-md-3 col-lg-4">
    <div>
        <label for="email" class="form-label m-0">Email</label>
        <input type="email" name="email" id="email" class="form-control shadow-none" max="255" value="{{$user->email??old('email')}}" required>
        @error('email')
            <span class="text-danger"><small><i>{{ $message }}</i></small></span>
        @enderror
    </div>
</div>
<div class="my-1 my-sm-2 col-12 col-sm-3 col-md-3">
    <div>
        <label for="telefone_principal" class="form-label m-0">telefone principal</label>
        <input type="telefone_principal" name="telefone_principal" id="telefone_principal" class="form-control shadow-none" max="15" value="{{$user->telefone_principal??old('telefone_principal')}}">
        @error('telefone_principal')
            <span class="text-danger"><small><i>{{ $message }}</i></small></span>
        @enderror
    </div>
</div>

<div class="my-1 my-sm-2 col-12 col-sm-3 col-md-3">
    <div>
        <label for="telefone_opcional" class="form-label m-0">telefone opcional</label>
        <input type="telefone_opcional" name="telefone_opcional" id="telefone_opcional" class="form-control shadow-none" value="{{$user->telefone_opcional??old('telefone_opcional')}}">
        @error('telefone_opcional')
            <span class="text-danger"><small><i>{{ $message }}</i></small></span>
        @enderror
    </div>
</div>
