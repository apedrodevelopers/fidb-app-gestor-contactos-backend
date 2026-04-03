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

function listarContactos(): array
{
    $caminhoFicheiro = "data/contactos.csv";
    $conteudo = file_get_contents($caminhoFicheiro);

    $contactos = explode("\n", $conteudo);

    $arrayContactos = [];

    foreach ($contactos as $contacto) {
        if ($contacto !== "") {
            $arrayContactos[] = explode(";", $contacto);
        }
    }

    // transformar para array associativo
    $arrayContactosAssociativo = [];

    foreach ($arrayContactos as $contacto) {
        $arrayContactosAssociativo[] = [
            "id" => $contacto[0],
            "nome" => $contacto[1],
            "apelido" => $contacto[2],
            "email" => $contacto[3],
            "telefone" => $contacto[4],
            "cargo" => $contacto[5],
            "empresa" => $contacto[6],
            "categoria" => $contacto[7],
            "cidade" => $contacto[8],
            "foto" => $contacto[9],
        ];
    }

    return $arrayContactosAssociativo;
}


function pesquisarContactos(string $valor): array
{
    // 1. buscar todos
    $registosExistentes = listarContactos();

    // 2. filtrar por telefone, nome, email
    $registosFiltrados = [];
    foreach ($registosExistentes as $registo) {
        if (
            $registo["nome"] == $valor 
            || $registo["telefone"] == $valor 
            || $registo["email"] == $valor
            // outros filtros
        ) {
            $registosFiltrados[] = $registo;
        }
    }

    return $registosFiltrados;
}
