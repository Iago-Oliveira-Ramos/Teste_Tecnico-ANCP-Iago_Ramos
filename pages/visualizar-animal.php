<?php
    require '../config/conexao.php';
    require_once '../funcoes.php';
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Animal - Visualizar</title>
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
        crossorigin="anonymous"
    >
  </head>
  <body>
    <?php include('../navbar.php'); ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Visualizar Animal
                            <a href="../index.php" class="btn btn-danger float-end">Voltar</a>
                        </h4>
                    </div>

                    <div class="card-body">
                        <?php 
                            if (isset($_GET['id'])) {
                                $animal_id = (int) $_GET['id'];

                                $stmt = $conexao->prepare("SELECT * FROM animais WHERE cga = ?");
                                $stmt->bind_param("i", $animal_id);
                                $stmt->execute();
                            
                                $result = $stmt->get_result();
                            
                                if ($result->num_rows > 0) {
                                    $animal = $result->fetch_assoc();
                                
                        ?>

                        <div class="mb-3">
                            <label>Nome</label>
                            <p class="form-control"><?=$animal['nome'];?></p>
                        </div>

                        <div class="mb-3">
                            <label>Série</label>
                            <p class="form-control"><?=$animal['serie'];?></p>
                        </div>

                        <div class="mb-3">
                            <label>RGN</label>
                            <p class="form-control"><?=$animal['rgn'];?></p>
                        </div>

                        <div class="mb-3">
                            <label>Sexo</label>
                            <p class="form-control"><?=informarSexoAnimal($animal['sexo']);?></p>
                        </div>

                        <div class="mb-3">
                            <label>Data Nascimento</label>
                            <p class="form-control"><?=date('d/m/Y', strtotime($animal['dt_nasc']));?></p>
                        </div>

                        <?php
                        
                        } else {
                            echo '<h5 style="text-align: center; padding-top: 10px">Animal não encontrado!</h5>';
                        }
                     } 
                        ?>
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