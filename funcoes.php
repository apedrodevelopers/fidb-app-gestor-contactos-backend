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
    $id = random_int(999, 999.999);

    $caminhoFicheiro = "data/contactos.csv";
    $conteudo = "$id;$nome;$apelido;$email;$telefone;$cargo;$empresa;$categoria;$cidade\n";

    file_put_contents($caminhoFicheiro, $conteudo, FILE_APPEND);
}
