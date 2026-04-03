<?php
require "funcoes.php";

$idContacto = $_GET["id"];

// 1. buscar todos registos
$registosExistentes = listarContactos();

// 2. filtrar os registos cujo ID seja diferente do requisitado
$registosFiltrados = [];
foreach ($registosExistentes as $registo) {
    if ($registo["id"] === $idContacto) {
        // se o ID for igual ao da requisicao entao salta o loop
        continue;
    }
    // adicionar num novo array
    $registosFiltrados[] = $registo;
    // array_push($registosFiltrados, $registo);
}
// 3. voltar a sobre o banco/arquivo com os dados filtrados
$caminhoFicheiro = "data/contactos.csv";

$conteudo = "";

foreach ($registosFiltrados as $contacto) {
    $id = $contacto["id"];
    $nome = $contacto["nome"];
    $apelido = $contacto["apelido"];
    $email = $contacto["email"];
    $telefone = $contacto["telefone"];
    $cargo = $contacto["cargo"];
    $empresa = $contacto["empresa"];
    $categoria = $contacto["categoria"];
    $cidade = $contacto["cidade"];
    $nomeImagem = $contacto["foto"];

    $conteudo = $conteudo . "$id;$nome;$apelido;$email;$telefone;$cargo;$empresa;$categoria;$cidade;$nomeImagem" . PHP_EOL;
}
// echo $conteudo;
file_put_contents($caminhoFicheiro, $conteudo);

header("Location: /app-gestor-contactos");

// echo "<pre>";
// var_dump($idContacto);
// print_r($registosExistentes);
// print_r($registosFiltrados);
// echo "</pre>";
