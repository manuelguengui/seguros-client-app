<div class="text-center">
    <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 150px; height: auto;">
</div>
<p>Prezado(a) Sr.(a) {{ $empresa }},</p>

<p>
    Verificamos que alguem está tentar recuperar a tua palavra-passe.
    Enviamos este email com um código abaixo para sabermos se é mesmo você.
</p>

<strong>Codigo:</strong> {{$code}}


<p>Atenciosamente, <br>
    Equipe {{ config('app.name') }}</p>
