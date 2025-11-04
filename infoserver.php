<!DOCTYPE html>
<html lang="it">

<head>
    <title>Info Server - TPSIT</title>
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
            
            <div class="col-9 p-0">
                <main class="p-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-warning text-dark">
                            Informazioni Server PHP
                        </div>
                        <div class="card-body p-0">
                            <div class="phpinfo-container">
                                <?php phpinfo()?>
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