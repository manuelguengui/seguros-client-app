<div class="text-center">
    <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 150px; height: auto;">
</div>
<p>Prezado(a) Sr.(a) {{ $empresa }},</p>

<p>
    Verificamos que esqueceu a sua palavra-passe. <br>
    Geramos uma nova senha para sua conta.
</p>

<p>Por questões de segurança, altera assim que acessar o sistema</p>
<strong>Nova palavra-passe:</strong> {{$password}}
<br>
Link de Acesso: <a href="https://globalseguro.likesyou.org/" target="_blank">globalseguro.likesyou.org/</a>

<p>Atenciosamente, <br>
    Equipe {{ config('app.name') }}</p>
