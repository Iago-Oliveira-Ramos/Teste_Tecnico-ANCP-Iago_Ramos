<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Animal - Cadastrar</title>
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
                        <h4>Adicionar Animal
                            <a href="../index.php" class="btn btn-danger float-end">Voltar</a>
                        </h4>
                    </div>

                    <div class="card-body">
                        <form action="../form-actions.php" method="POST"> 
                            <div class="mb-3">
                                <label>Nome</label>
                                <input type="text" name="nome" class="form-control" autocomplete="off" maxlength="24" required>
                            </div>

                            <div class="mb-3">
                                <label>Série</label>
                                <input type="text" name="serie" class="form-control" autocomplete="off" maxlength="4" required>
                            </div>

                            <div class="mb-3">
                                <label>RGN</label>
                                <input type="text" name="rgn" class="form-control" autocomplete="off" maxlength="16" required>
                            </div>

                            <div class="mb-3">
                                <label>Sexo</label>
                                <select name="sexo" class="form-control" required>
                                    <option value="">Selecione o sexo</option>
                                    <option value="1">Macho</option>
                                    <option value="2">Fêmea</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Data Nascimento</label>
                                <input type="date" name="dataNascimento" class="form-control" autocomplete="off" max="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="mb-3">
                                <button type="submit" name="cadastrar_animal" class="btn btn-primary">Salvar</button>
                            </div>
                        </form>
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