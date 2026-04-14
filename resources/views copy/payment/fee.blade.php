@extends('main.main')
@section('main-content')
    <h4>Pagamento de propina</h4>

    <form action="">
        @include('payment.util.form')

        <div class="row mt-3">
            <div class="col-12 col-sm-4 col-md-7">
                <ul class="list-unstyled">
                    <li><label for=""><input type="checkbox" class="form-label" class="form-check-input shadow-none">
                            Janeiro</label></li>
                    <li><label for=""><input type="checkbox" class="form-label" class="form-check-input shadow-none">
                            Janeiro</label></li>
                </ul>
            </div>

            <div class="col-12 col-sm-4 col-md">
                <input type="submit" value="Registrar" class="btn btn-primary shadow-none">
            </div>
    </form>
    </div>
@endsection
