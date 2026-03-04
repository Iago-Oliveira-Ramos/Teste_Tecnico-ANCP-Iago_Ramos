<?php
session_start(); 
require 'config/conexao.php';
require_once "funcoes.php";

$sql = "SELECT * FROM animais";
$params = [];
$types = "";
                                
if (isset($_GET['maior2'])) {
    $sql .= " WHERE dt_nasc <= DATE_SUB(CURDATE(), INTERVAL ? YEAR)";
    $params[] = 2;
    $types .= "i";
}
                                
$sql .= " ORDER BY created_at";
                                
$stmt = $conexao->prepare($sql);
                                
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
                                
$stmt->execute();

$animais = $stmt->get_result();
$temAnimais = $animais->num_rows > 0;
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Animais</title>
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
        crossorigin="anonymous"
    >
    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >
  </head>
  <body>
    <?php include('navbar.php'); ?>

    <div class="container mt-4"> 

        <?php include('mensagem.php'); ?>

        <div class="row"> 
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4> Lista de Animais
                            <a href="pages/cadastrar-animal.php" class="btn btn-primary float-end"><span class="bi-plus-lg"></span>&nbsp;Adicionar Animal</a>
                        </h4>
                    </div>

                    <div class="ms-3 mt-3 mb-1">
                        <form method="GET">
                            <label class="me-3">
                                <input type="checkbox" name="maior2" value="1"
                                    <?= isset($_GET['maior2']) ? 'checked' : '' ?>>
                                    Mostrar apenas maiores de 2 anos
                            </label>

                                <button type="submit" class="btn btn-outline-light text-dark border btn-sm">
                                    Filtrar
                                </button>
                            </form>
                        </div>
                 
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <?php if ($temAnimais): ?>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>Série</th>
                                        <th>RGN</th>
                                        <th>Data Nasc.</th>
                                        <th>Idade</th>
                                        <th>Sexo</th>
                                        <th>Data Cad.</th>
                                        <th>Ações </th>
                                    </tr>
                                </thead>
                            <?php endif; ?>

                            <tbody>
                                <?php
                                    if (mysqli_num_rows($animais) > 0){
                                        foreach($animais as $animal){
                                ?>
                                <tr> 
                                    <td><?=$animal['cga']?></td>
                                    <td><?=$animal['nome']?></td>
                                    <td><?=$animal['serie']?></td>
                                    <td><?=$animal['rgn']?></td>
                                    <td><?=date('d/m/Y', strtotime($animal['dt_nasc']))?></td>
                                    <td><?=calcularIdadeAnimal($animal['dt_nasc'])?></td>
                                    <td><?=informarSexoAnimal($animal['sexo'])?></td>
                                    <td><?=date('d/m/Y H:i', strtotime($animal['created_at']))?></td>
                                    <td>
                                        <a href="pages/visualizar-animal.php?id=<?=$animal['cga']?>" class="btn btn-secondary btn-sm"><span class="bi-eye-fill"></span>&nbsp;Visualizar</a>
                                        <a href="pages/editar-animal.php?id=<?=$animal['cga']?>" class="btn btn-success btn-sm"><span class="bi-pencil-fill"></span>&nbsp;Editar</a>
                                        <form action="form-actions.php" method="POST" class="d-inline"> 
                                            <button onclick="return confirm('Deseja realmente excluir o animal?')" type="submit" name="deletar_animal" value="<?=$animal['cga']?>" class="btn btn-danger btn-sm">
                                            <span class="bi-trash3-fill"></span>&nbsp; Excluir
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                                } 
                                }
                                else {
                                    echo '<h5 style="text-align: center; padding-top: 20px">Nenhum animal cadastrado! Clique no botão ao lado para cadastrar.</h5>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
        crossorigin="anonymous">
    </script>
  </body>
</html>