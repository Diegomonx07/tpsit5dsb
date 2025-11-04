<?php
$xmlFile = 'xml/menu.xml';
$xsdFile = 'xml/menu.xsd';

function getPiatti($xmlFile) {//converte un oggetto XML complesso in un array PHP semplice
    $piatti = [];
    if (file_exists($xmlFile)) {
        $xml = simplexml_load_file($xmlFile);//Converte un file XML in un oggetto SimpleXML
        foreach ($xml->piatto as $piatto) {
            $piatti[] = [
                'nome' => (string)$piatto->nome,//SimpleXML restituisce oggetti, non stringhe/numeri direttamente
                'tipologia' => (string)$piatto->tipologia,
                'descrizione' => (string)$piatto->descrizione,
                'prezzo' => (float)$piatto->prezzo,
                'vegetariano' => (string)$piatto->vegetariano,
                'vegano' => (string)$piatto->vegano
            ];
        }
    }
    return $piatti;
}

function savePiattoToXML($xmlFile, $piattoData) {//gestisce sia la creazione che l'aggiornamento del file XML, con formattazione avanzata
    if (file_exists($xmlFile)) {
        $xml = simplexml_load_file($xmlFile);
    } else {
        $xml = new SimpleXMLElement('<?xml version="1.0"?><menu></menu>');//Crea una struttura XML da zero aggiungendo elementi figli
    }
    
    $newPiatto = $xml->addChild('piatto');//Crea nuovi elementi
    $newPiatto->addChild('nome', $piattoData['nome']);
    $newPiatto->addChild('tipologia', $piattoData['tipologia']);
    $newPiatto->addChild('descrizione', $piattoData['descrizione']);
    $newPiatto->addChild('prezzo', $piattoData['prezzo']);
    $newPiatto->addChild('vegetariano', $piattoData['vegetariano']);
    $newPiatto->addChild('vegano', $piattoData['vegano']);
    
    $dom = new DOMDocument('1.0');//Crea un XML ben formattato invece di una singola riga
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    
    return $dom->save($xmlFile);
}

function validateXML($xmlFile, $xsdFile) { //implementa la validazione XML contro uno schema XSD per verificare la correttezza strutturale
    if (!file_exists($xmlFile) || !file_exists($xsdFile)) {
        return false;
    }
    
    $dom = new DOMDocument();
    $dom->load($xmlFile);
    
    return $dom->schemaValidate($xsdFile);//Valida che l'XML rispetti le regole definite nel file XSD
}

$piatti = getPiatti($xmlFile);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $tipologia = $_POST['tipologia'] ?? '';
    $descrizione = $_POST['descrizione'] ?? '';
    $prezzo = $_POST['prezzo'] ?? '';
    $vegetariano = $_POST['vegetariano'] ?? 'no';
    $vegano = $_POST['vegano'] ?? 'no';

    if (!empty($nome) && !empty($tipologia) && !empty($descrizione) && !empty($prezzo)) {
        $nuovo_piatto = [
            'nome' => htmlspecialchars($nome),//Converte caratteri speciali in entità HTML
            'tipologia' => htmlspecialchars($tipologia),
            'descrizione' => htmlspecialchars($descrizione),
            'prezzo' => (float)$prezzo,
            'vegetariano' => $vegetariano,
            'vegano' => $vegano
        ];
        
        if (savePiattoToXML($xmlFile, $nuovo_piatto)) {
            $piatti = getPiatti($xmlFile);
            $successMessage = '<div class="alert alert-success mt-3">Piatto aggiunto con successo al menu.xml!</div>';
        } else {
            $errorMessage = '<div class="alert alert-danger mt-3">Errore nel salvataggio del file XML.</div>';
        }
    } else {
        $errorMessage = '<div class="alert alert-danger mt-3">Per favore, compila tutti i campi obbligatori.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <title>Gestione Menu XML - TPSIT</title>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-primary">Gestione Menu XML</h2>
                        <div>
                        </div>
                    </div>

                    <?php echo $successMessage ?? ''; ?>
                    <?php echo $errorMessage ?? ''; ?>

                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Aggiungi Nuovo Piatto</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nome" class="form-label">Nome Piatto *</label>
                                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Inserisci il nome del piatto">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tipologia" class="form-label">Tipologia *</label>
                                            <select class="form-select" id="tipologia" name="tipologia">
                                                <option value="">Seleziona tipologia</option>
                                                <option value="antipasto">Antipasto</option>
                                                <option value="primo">Primo</option>
                                                <option value="secondo">Secondo</option>
                                                <option value="contorno">Contorno</option>
                                                <option value="dolce">Dolce</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="descrizione" class="form-label">Descrizione *</label>
                                    <textarea class="form-control" id="descrizione" name="descrizione" rows="2" placeholder="Descrivi il piatto..."></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="prezzo" class="form-label">Prezzo (€) *</label>
                                            <input type="number" class="form-control" id="prezzo" name="prezzo" step="0.01" min="0" placeholder="0.00">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Vegetariano</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vegetariano" id="vegetariano_si" value="si">
                                                    <label class="form-check-label" for="vegetariano_si">Sì</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vegetariano" id="vegetariano_no" value="no" checked>
                                                    <label class="form-check-label" for="vegetariano_no">No</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Vegano</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vegano" id="vegano_si" value="si">
                                                    <label class="form-check-label" for="vegano_si">Sì</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vegano" id="vegano_no" value="no" checked>
                                                    <label class="form-check-label" for="vegano_no">No</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Aggiungi Piatto e Validate</button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Menu - Lista Piatti 
                                <span class="badge bg-light text-dark ms-2"><?php echo count($piatti); ?> piatti</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($piatti)): ?>
                                <div class="text-center py-4">
                                    <p class="text-muted">Nessun piatto nel menu. Aggiungi il primo piatto!</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Nome</th>
                                                <th>Tipologia</th>
                                                <th>Descrizione</th>
                                                <th>Prezzo</th>
                                                <th class="text-center">Vegetariano</th>
                                                <th class="text-center">Vegano</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($piatti as $piatto): ?>
                                                <tr>
                                                    <td><strong><?php echo htmlspecialchars($piatto['nome']); ?></strong></td>
                                                    <td>
                                                        <span class="badge bg-info text-dark"><?php echo htmlspecialchars($piatto['tipologia']); ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($piatto['descrizione']); ?></td>
                                                    <td><strong class="text-success">€<?php echo number_format($piatto['prezzo'], 2); ?></strong></td>
                                                    <td class="text-center">
                                                        <?php if ($piatto['vegetariano'] === 'si'): ?>
                                                            <span class="badge bg-success">Sì</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($piatto['vegano'] === 'si'): ?>
                                                            <span class="badge bg-success">Sì</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>