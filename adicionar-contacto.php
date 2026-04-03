<?php
require "funcoes.php";

// Recuper os dados
$nome = $_POST["primeiro_nome"];
$apelido = $_POST["apelido"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];
$cargo = $_POST["cargo"];
$empresa = $_POST["empresa"];
$categoria = $_POST["categoria"];
$cidade = $_POST["cidade"];

$caminhoImagem = $_FILES["foto"]["tmp_name"];

// Validar

// Salvar os dados
salvarContacto(
    $nome,
    $apelido,
    $email,
    $telefone,
    $cargo,
    $empresa,
    $categoria,
    $cidade,
    $caminhoImagem
);

// Redirecionar o usuario na pagina inicial
header("Location: /app-gestor-contactos");
// header("Location: http://localhost/app-gestor-contactos/index.php");

// http://localhost/app-gestor-contactos/uploads/477048.jpg