<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
  </head>

  <body>
    <section class="container" id="conteudo">

      <img src="https://globalseguros.is-great.org/public/empresa/{{ $empresa->logo }}" alt="" width="180"
        height="180">
      <h4>CONTRATO DE APÓLICE DE SEGURO EMPRESARIAL</h4>
      <div>
        <strong>Número da Apólice: </strong> {{ $empresa->apolice_id ?? '' }}<br>

      </div>

      <h3> ### 1. AS PARTES</h3>

      <p>De um lado, <strong>Global Seguros</strong>,denominada **SEGURADORA**, e do outro lado, a empresa abaixo
        qualificada, doravante denominada **SEGURADO**:</p>

      <div>
        <strong>Empresa: </strong> {{ $empresa->empresa ?? '' }}<br>
        <strong>NIF: </strong> {{ $empresa->nif ?? '' }}<br>
        <strong>Email: </strong> {{ $empresa->email ?? '' }}<br>
        <strong>Email: </strong> {{ $empresa->telefone ?? '' }}<br>
        <strong>Representante: </strong> {{ $empresa->representante ?? 'Indefinido' }}<br>
        <strong>Endereço: </strong> {{ $empresa->endereco ?? '' }}<br>
      </div>

      ---

      <h3> ### 2. OBJECTO DO CONTRATO</h3>
      <p>O presente contrato tem por objecto a prestação de serviços de seguro e a cobertura de riscos descritos nesta
        apólice,
        mediante o pagamento do prémio estipulado, sujeitando-se as partes às cláusulas aqui estabelecidas e à
        legislação em
        vigor.</p>

      ---

      <h3> ### 3. COBERTURAS CONTRATADAS E CAPITAIS SEGURADOS</h3>
      <p> A Seguradora garante o pagamento de indemnizações por danos decorrentes dos riscos cobertos, até ao limite
        máximo
        dos
        capitais abaixo discriminados:</p>

      <h4>## 3.1 Coberturas</h4>

      <ol>
        @foreach ($empresa->coberturas as $cobertura)
          <li>{{ $cobertura->cobertura }}</li>
          <p>$cobertura->descricao</p>
        @endforeach
      </ol>

      ---

      ---

      <h3> ### 4. OBRIGAÇÕES DO SEGURADO</h3>
      O Segurado compromete-se a:
      <ol>
        <li>Prestar informações verdadeiras e completas sobre o risco a segurar.</li>
        <li>Comunicar imediatamente à Seguradora qualquer alteração que agrave o risco coberto.</li>
        <li>Tomar todas as medidas ao seu alcance para evitar ou minorar os danos em caso de sinistro.</li>
        <li>Notificar a Seguradora num prazo máximo de **[X] dias** após a ocorrência de qualquer sinistro.</li>
      </ol>



      ---
      <h3> ### 5. EXCLUSÕES GERAIS</h3>
      Ficam expressamente excluídos da cobertura deste contrato os danos decorrentes de:
      <ul>
        <li>
          Negligência grave ou dolo do Segurado ou dos seus representantes.
        </li>
        <li>
          Guerra, atos de terrorismo, revolução ou perturbações da ordem pública.
        </li>
        <li>
          Desgaste natural dos bens segurados ou falta de manutenção adequada.
        </li>
      </ul>

      ---

      <h3> ### 6. FORO E LEGISLAÇÃO APLICÁVEL</h3>
      <p>Para a resolução de qualquer litígio emergente deste contrato, as partes elegem o foro da Comarca de
        [SUA_CIDADE],
        com
        expressa renúncia a qualquer outro.

        Por estarem de pleno acordo, o presente contrato é emitido e assinado digitalmente pelo sistema para os devidos
        efeitos legais.</p>

      ---



    </section>
    <script src="{{ asset('asset/js/htmlTopdf.js') }}"></script>

    <script>
      //   window.onload = function() {
      // const elementoContrato = document.getElementById('conteudo');

      // const opcoes = {
      //   margin: [3, 2.5, 2.5, 3], // Margem em milímetros: [Top, Left, Bottom, Right]
      //   filename: 'contrato_seguradora.pdf',
      //   image: {
      //     type: 'png',
      //     quality: 1
      //   },
      //   html2canvas: {
      //     scale: 2,
      //     useCORS: true
      //   },
      //   jsPDF: {
      //     unit: 'mm',
      //     format: 'a4',
      //     orientation: 'portrait'
      //   },
      //   pagebreak: {
      //     mode: ['avoid-all', 'css']
      //   } // Evita quebrar tabelas ou assinaturas ao meio
      // };


      // const elemento = document.getElementById('conteudo');
      // html2pdf().set(opcoes).from(elemento).save('meu_html.pdf');
      const el = document.documentElement;

      const opt = {
        margin: 0.5,
        filename: 'aula1.pdf',
        image: {
          type: 'jpeg',
          quality: 0.98
        },
        html2canvas: {
          scale: 2
        },
        jsPDF: {
          unit: 'in',
          format: 'letter',
          orientation: 'portrait'
        }
      };

      html2pdf()
        .set(opt)
        .from(el)
        .outputPdf('bloburl')
        .then((url) => {
          window.location.href = url; // abre na mesma aba
        });

      //   }
    </script>

  </body>

</html>
