
<div class="text-center">
  <img src="{{ asset('logotipo.webp') }}" alt="Logo" style="width: 150px; height: auto;">
</div>
<h4>Seja muito bem-vindo(a)! <span class="text-primary">{{ config('app.name') }}</span></h4>

<p>Agradecemos pela confiança depositada nos nossos serviços. A partir deste momento, a sua empresa passa a contar com
    uma equipa comprometida em oferecer segurança, confiança e suporte sempre que necessário.</p>

<p>Estamos empenhados em disponibilizar soluções de seguro eficientes, atendimento de qualidade e acompanhamento
    contínuo para garantir a proteção do seu património e das suas operações.</p>

<p>Caso tenha qualquer dúvida ou necessite de assistência, a nossa equipa estará sempre disponível para ajudar.</p>

<p>Atenciosamente,
    Equipe da Seguradora <br>
    <span class="text-primary">{{ config('app.name') }}</span>
</p>

<p>Seu cadastro foi realizado com sucesso. Abaixo estão suas informações de acesso:</p>
Link de Acesso: <a href="http://globalseguro.likesyou.org/" target="_blank">Globalseguros</a>

<p>Informação de Acesso</p>
<ul>
    <li>Empresa: {{ $empresa }}</li>
    <li>Email: {{ $email }}</li>
    <li>Password: {{ $password }}</li>
    <li>Apolice: {{ $apolice }}</li>
</ul>
