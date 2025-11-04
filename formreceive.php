<!DOCTYPE html>
<html lang="it">

<head>
    <title>Ricezione Form - TPSIT</title>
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
                        <div class="card-header bg-info text-white">
                            Ricezione Dati Form (GET)
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success">
                                <h4>Registrazione completata!</h4>
                                <p>Benvenuto: <?php echo htmlspecialchars($_GET['nome'] ?? ''); ?> <?php echo htmlspecialchars($_GET['cognome'] ?? ''); ?></p>
                            </div>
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