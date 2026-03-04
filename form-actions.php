<?php
session_start();
require 'config/conexao.php';
require_once 'funcoes.php';

if (isset($_POST['cadastrar_animal'])) {

    validaDados();

    $nome = trim($_POST['nome']);
    $serie = trim($_POST['serie']);
    $rgn = trim($_POST['rgn']);
    $sexo = (int) $_POST['sexo'];
    $dataNascimento = trim($_POST['dataNascimento']);

    $stmt = $conexao->prepare(
        "INSERT INTO animais (nome, serie, rgn, sexo, dt_nasc) 
         VALUES (?, ?, ?, ?, ?)"
    );

    if ($stmt) {

        $stmt->bind_param("sssis", $nome, $serie, $rgn, $sexo, $dataNascimento);

        if ($stmt->execute()) {
            $_SESSION['mensagem'] = 'Animal cadastrado com sucesso!';
        } else {
            $_SESSION['mensagem'] = 'Erro ao executar: ' . $stmt->error;
        }

        $stmt->close();

    } else {
        $_SESSION['mensagem'] = 'Erro na preparação: ' . $conexao->error;
    }

    header('Location: index.php');
    exit;
}

if (isset($_POST['editar_animal'])) {

    validaDados();

    $animal_id = (int) $_POST['animal_id'];
    $nome = trim($_POST['nome']);
    $serie = trim($_POST['serie']);
    $rgn = trim($_POST['rgn']);
    $sexo = (int) $_POST['sexo'];
    $dataNascimento = trim($_POST['dataNascimento']);

    $stmt = $conexao->prepare(
        "UPDATE animais 
         SET nome = ?, 
             serie = ?, 
             rgn = ?, 
             sexo = ?, 
             dt_nasc = ?
         WHERE cga = ?"
    );

    if ($stmt) {

        $stmt->bind_param(
            "sssisi",
            $nome,
            $serie,
            $rgn,
            $sexo,
            $dataNascimento,
            $animal_id
        );

        if ($stmt->execute()) {

            if ($stmt->affected_rows > 0) {
                $_SESSION['mensagem'] = 'Animal atualizado com sucesso!';
            } else {
                $_SESSION['mensagem'] = 'Nenhuma alteração foi feita.';
            }

        } else {
            $_SESSION['mensagem'] = 'Erro ao executar: ' . $stmt->error;
        }

        $stmt->close();

    } else {
        $_SESSION['mensagem'] = 'Erro na preparação: ' . $conexao->error;
    }

    header('Location: index.php');
    exit;
}

if (isset($_POST['deletar_animal'])) {

    $animal_id = (int) $_POST['deletar_animal'];

    $stmt = $conexao->prepare(
        "DELETE FROM animais WHERE cga = ?"
    );

    if ($stmt) {

        $stmt->bind_param("i", $animal_id);

        if ($stmt->execute()) {

            if ($stmt->affected_rows > 0) {
                $_SESSION['mensagem'] = 'Animal deletado com sucesso!';
            } else {
                $_SESSION['mensagem'] = 'Animal não encontrado.';
            }

        } else {
            $_SESSION['mensagem'] = 'Erro ao executar: ' . $stmt->error;
        }

        $stmt->close();

    } else {
        $_SESSION['mensagem'] = 'Erro na preparação: ' . $conexao->error;
    }

    header('Location: index.php');
    exit;
}

?>