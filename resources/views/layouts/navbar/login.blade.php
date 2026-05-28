@if (!session('empresa'))
  <div
    class="offcanvas offcanvas-end {{ $errors->has('email') || $errors->has('password') || $errors->has('sessao') ? 'show' : '' }}"
    tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title text-center" id="offcanvasRightLabel">Entrar</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <form action="{{ route('logar') }}" method="POST">
        @csrf

        @error('sessao')
          <p class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </p>
        @enderror


        <div class="row">
          <div class="col-12 mt-2">
            <div>
              <label for="email" class="form-label m-0">Email</label>
              <input type="text" name="email" class="form-control shadow-none" id="email"
                placeholder="Digite email da sua conta">
              @error('email')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="col-12 mt-2">
            <div>
              <label for="palavra_passe" class="form-label m-0">Palavra-passe</label>
              <input type="password" name="password" class="form-control shadow-none" id="palavra_passe"
                placeholder="Digite sua palavra-passe">
              @error('password')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="col-12 mt-2 text-center">
            <input type="submit" class="btn btn-primary shadow-none w-50" value="Entrar">
            <p class="text-center">
              Esqueceu palavra-passe <br> <a href="{{ route('recuperar_senha') }}"
                class="text-decoration-none">Recuperar</a>
            </p>
          </div>
        </div>
      </form>
    </div>
  </div>
@endif
