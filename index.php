<!DOCTYPE html>
<html lang="it">

<head>
    <title>TPSIT - Monaldi Diego</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.css">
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
                    <div class="info-box mb-4">
                        <h2>Esercizi TPSIT</h2>
                        <p class="mb-0">Raccolta di esercizi di Tecnologie e Progettazione di Sistemi Informatici e Telecomunicazioni</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    Informazioni Studente
                                </div>
                                <div class="card-body">
                                    <p><strong>Nome:</strong> Monaldi Diego</p>
                                    <p><strong>Classe:</strong> 5DSB</p>
                                    <p><strong>Materia:</strong> TPSIT</p>
                                    <p><strong>Anno Scolastico:</strong> 2025-2026</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    Navigazione
                                </div>
                                <div class="card-body">
                                    <p>Seleziona una pagina dal menu laterale:</p>
                                    <div class="d-grid gap-2">
                                        <a href="infoserver.php" class="btn btn-secondary">
                                            Info Server
                                        </a>
                                    </div>
                                </div>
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