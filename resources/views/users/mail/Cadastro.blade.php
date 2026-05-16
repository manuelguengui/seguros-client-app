<div class="text-center">
    <img src="{{ asset('logotipo.webp') }}" alt="Logo" style="width: 150px; height: auto;">
</div>
<p>Prezado(a) Sr.(a) {{ $nome }},</p>

<p>Seja bem-vindo(a) à {{ config('app.name') }}.</p>

<p>
    O seu cadastro no sistema foi realizado com sucesso. Abaixo seguem as suas credenciais de acesso:
</p>

<span class="text-primary">🔐 Dados de Acesso</span>
<hr>
Link de Acesso: <a href="https://globalseguros.is-great.org/" target="_blank">globalseguros.ise-great.org</a>


<p>Usuário: {{ $nome }} <br>
    Email: {{ $email }} <br>
    Senha Temporária: {{ $password }}</p>

<p>Por motivos de segurança, recomendamos que altere a sua senha no primeiro acesso.</p>

<p>Caso encontre alguma dificuldade para acessar o sistema, entre em contacto com o administrador ou com a nossa equipa
    de suporte.
</p>
<p>Desejamos sucesso nas suas atividades.</p>

<p>Atenciosamente, <br>
    Equipe {{ config('app.name') }}</p>
