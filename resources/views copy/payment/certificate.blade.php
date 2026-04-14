@extends('main.main')
@section('main-content')
<h4>Pagamento de certificado</h4>

<form action="">
  @include('payment.util.form')

  <div class="mt-3">
    <input type="submit" value="Registrar" class="btn btn-primary shadow-none">
  </div>
</form>

@endsection