<div class="my-1 col-12 col-sm-3 col-md-3 col-lg-4">
    <div>
        <label for="email" class="form-label m-0">Email</label>
        <input type="email" name="email" id="email" class="form-control shadow-none" max="255" value="{{$user->email??old('email')}}" required>
        @error('email')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
<div class="my-1 col-12 col-sm-3 col-md-3">
    <div>
        <label for="tel" class="form-label m-0">Telefone (principal)</label>
        <input type="tel" name="tel" id="tel" class="form-control shadow-none" max="15" value="{{$user->tel??old('tel')}}">
        @error('tel')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="my-1 col-12 col-sm-3 col-md-3">
    <div>
        <label for="tel_secondary" class="form-label m-0">Telefone (opcional)</label>
        <input type="tel" name="tel_secondary" id="tel_secondary" class="form-control shadow-none" value="{{$user->tel_secondary??old('tel_secondary')}}">
        @error('tel_secondary')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
