<?php

function salvarContacto(
    string $nome,
    string $apelido,
    string $email,
    string $telefone,
    string $cargo,
    string $empresa,
    string $categoria,
    string $cidade
): void {
    $caminhoFicheiro = "data/contactos.csv";
    $conteudo = "$nome;$apelido;$email;$telefone;$cargo;$empresa;$categoria;$cidade\n";

    file_put_contents($caminhoFicheiro, $conteudo, FILE_APPEND);
}
