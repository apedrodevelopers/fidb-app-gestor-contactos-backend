<?php

echo "<pre>";
print_r(
    $_POST
);
echo "</pre>";

// Recuper os dados
$nome = $_POST["primeiro_nome"];
$apelido = $_POST["apelido"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];
$cargo = $_POST["cargo"];
$empresa = $_POST["empresa"];
$categoria = $_POST["categoria"];
$cidade = $_POST["cidade"];

// Validar


// Salvar os dados
$caminhoFicheiro = "data/contactos.csv";
$conteudo = "$nome;$apelido;$email;$telefone;$cargo;$empresa;$categoria;$cidade\n";

file_put_contents($caminhoFicheiro, $conteudo, FILE_APPEND);