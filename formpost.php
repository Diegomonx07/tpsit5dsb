<!DOCTYPE html>
<html lang="it">

<head>
    <title>Form POST - TPSIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <header class="row bg-light border-bottom py-4">
            <div class="col-12 text-center">
                <?php require 'inc/header.php'; ?>
            </div>
        </header>

        <div class="row mt-4">
            <div class="col-3 bg-light p-4">
                <?php require 'inc/menu.php'; ?>
            </div>

            <div class="col-9">
                <main class="p-3">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            Form Registrazione (POST)
                        </div>
                        <div class="card-body">
                            <?php if ($_SERVER["REQUEST_METHOD"] != "POST") { ?>
                                <form action="" method="POST">
                                    <div class="mb-3">
                                        <label for="nome" class="form-label">Nome:</label>
                                        <input type="text" class="form-control" id="nome" name="nome">
                                    </div>
                                    <div class="mb-3">
                                        <label for="cognome" class="form-label">Cognome:</label>
                                        <input type="text" class="form-control" id="cognome" name="cognome">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Invia</button>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                </form>
                            <?php } else { 
                                $nome = htmlspecialchars($_POST['nome'] ?? '');
                                $cognome = htmlspecialchars($_POST['cognome'] ?? '');
                                
                                if (empty($nome) || empty($cognome)) {
                                    echo "<div class='alert alert-warning'>Entrambi i campi sono obbligatori</div>";
                                    ?>
                                    <form action="" method="POST">
                                        <div class="mb-3">
                                            <label for="nome" class="form-label">Nome:</label>
                                            <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $nome; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="cognome" class="form-label">Cognome:</label>
                                            <input type="text" class="form-control" id="cognome" name="cognome" value="<?php echo $cognome; ?>">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Invia</button>
                                        <button type="reset" class="btn btn-secondary">Reset</button>
                                    </form>
                                <?php } else { ?>
                                    <div class="alert alert-success">
                                        <h4>Registrazione completata!</h4>
                                        <p>Benvenuto: <?php echo $nome; ?> <?php echo $cognome; ?></p>      
                                    </div>
                                <?php }
                            } ?>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <footer class="row bg-light border-top py-3 mt-4">
            <div class="col-12 text-center">
                <?php require 'inc/footer.php'; ?>
            </div>
        </footer>
    </div>
</body>
</html>