<?php

/**
 * Todos os compos relacionada com a tabela user, podem ser referenciadas aqui.
 * Para os dados que possam ser alterado na tabela de User devem ser descritos e ou actualizados 
 * neste arquivo, por exemplo, supondo que a tabela de user tem o campo genero do tipo enum, e escte campo tem apenas os valores MAsculino e Feninino, e du queres adicionar mas um outro valor que é "Não divulgado", tu deves também actualizar as constantes aqui neste arquivo.
 * **/


return [

  "SEXO" => [
    "M",
    "F"
  ],

  "ACESSO"=>[
    "Aluno",
    "Formador",
    "Programador",
    "Secretário",
    "Tecnico de Informática",
  ]


];
