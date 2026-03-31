<?php

function salvarContacto(
    string $nome,
    string $apelido,
    string $email,
    string $telefone,
    string $cargo,
    string $empresa,
    string $categoria,
    string $cidade,
    string $origemImagem
): void {
    $id = random_int(999, 999999);
    $nomeImagem = "$id.jpg";

    $caminhoFicheiro = "data/contactos.csv";
    $conteudo = "$id;$nome;$apelido;$email;$telefone;$cargo;$empresa;$categoria;$cidade;$nomeImagem" . PHP_EOL;
    file_put_contents($caminhoFicheiro, $conteudo, FILE_APPEND);

    $destinoImagens = "uploads/$nomeImagem";

    salvarImagem($origemImagem, $destinoImagens);
}

function salvarImagem(
    string $origemImagem,
    string $destinoImagens
): void {
    move_uploaded_file($origemImagem, $destinoImagens);
}


