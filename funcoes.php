<?php

function calcularIdadeAnimal($dataNascimento)
{
    if (empty($dataNascimento)) {
        return "-";
    }

    $nascimento = new DateTime($dataNascimento);
    $hoje = new DateTime();

    if ($nascimento > $hoje) {
        return "Data inválida";
    }

    $diferenca = $hoje->diff($nascimento);

    // Se tiver 1 ano ou mais
    if ($diferenca->y >= 1) {
        return $diferenca->y . " " . ($diferenca->y == 1 ? "ano" : "anos");
    }

    // Se tiver 1 mês ou mais
    if ($diferenca->m >= 1) {
        return $diferenca->m . " " . ($diferenca->m == 1 ? "mês" : "meses");
    }

    // Se for menos de 1 mês (inclui 0 dias)
    return $diferenca->d . " " . ($diferenca->d == 1 ? "dia" : "dias");
}

function informarSexoAnimal($sexo){
    if((int)($sexo ?? 0) === 1) return "Macho";

    if((int)($sexo ?? 0) === 2) return "Fêmea";

    return "Sexo inválido!";
}

function validaDados(){
    $erros = [];

// Nome
$nome = trim($_POST['nome']);
if (empty($nome) || strlen($nome) > 24) {
    $erros[] = "Nome inválido. Máximo 24 caracteres.";
}

// Série
$serie = trim($_POST['serie']);
if (empty($serie) || strlen($serie) > 4) {
    $erros[] = "Série inválida. Máximo 4 caracteres.";
}

// RGN
$rgn = trim($_POST['rgn']);
if (empty($rgn) || strlen($rgn) > 16) {
    $erros[] = "RGN inválido. Máximo 16 caracteres.";
}

// Sexo (apenas 1 ou 2)
$sexo = $_POST['sexo'];
if (!in_array($sexo, [1, 2])) {
    $erros[] = "Sexo inválido.";
}

// Data de nascimento
$dt_nasc = $_POST['dataNascimento'];
$dataAtual = date('Y-m-d');

if (empty($dt_nasc) || $dt_nasc > $dataAtual) {
    $erros[] = "Data de nascimento inválida.";
}

// Verifica se há erros
if (!empty($erros)) {
    foreach ($erros as $erro) {
        echo "<p style='color:red;'>$erro</p>";
    }
    exit;
}
}