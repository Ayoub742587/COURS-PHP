<?php
// Fichier JSON pour stocker les données
$fichier = 'personnes.json';
$personneEnModification = null;
$indiceModification = null;

// Charger les données du fichier JSON
if (file_exists($fichier) && filesize($fichier) > 0) {
    $tabPersonnes = json_decode(file_get_contents($fichier), true);
} else {
    $tabPersonnes = [];
}

// Vérifier si on clique sur modifier
if (isset($_GET['action']) && $_GET['action'] == 'modifier' && isset($_GET['indice'])) {
    $indiceModification = $_GET['indice'];
    $personneEnModification = $tabPersonnes[$indiceModification];
}

// Ajouter une personne
if (isset($_POST['enreg'])) {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $adr = $_POST['adr'];
    $tel = $_POST['tel'];

    // Si c'est une modification
    if (isset($_POST['indice_modif']) && $_POST['indice_modif'] != '') {
        $indice = $_POST['indice_modif'];
        $tabPersonnes[$indice] = array(
            'prenom' => $prenom,
            'nom' => $nom,
            'adr' => $adr,
            'tel' => $tel
        );
    } else {
        // Sinon ajouter une nouvelle personne
        $tabPersonnes[] = array(
            'prenom' => $prenom,
            'nom' => $nom,
            'adr' => $adr,
            'tel' => $tel
        );
    }

    // Sauvegarder dans le fichier JSON
    file_put_contents($fichier, json_encode($tabPersonnes, JSON_PRETTY_PRINT));
    
    // Redirection pour nettoyer le formulaire
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Supprimer une personne
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['indice'])) {
    $indice = $_GET['indice'];
    
    // Retirer l'élément du tableau
    unset($tabPersonnes[$indice]);
    
    // Réindexer le tableau
    $tabPersonnes = array_values($tabPersonnes);
    
    // Sauvegarder dans le fichier JSON
    file_put_contents($fichier, json_encode($tabPersonnes, JSON_PRETTY_PRINT));
    
    // Redirection
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP2 Form & Table</title>
    <!-- Lien vers le fichier CSS -->
    <link rel="stylesheet" href="Style CSS/bootstrap.CSS">
    <link rel="stylesheet" href="Style CSS/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1f3a 0%, #16213e 100%);
            min-height: 100vh;
        }

        #container {
            background-color: #f5f5f5;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            padding: 20px;
        }

        h1 {
            color: #2c3e50;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            font-weight: 700;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        form {
            background: white;
            border-radius: 8px;
            padding: 0;
        }

        .card-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border-radius: 8px 8px 0 0;
            border: none;
            font-weight: bold;
            padding: 18px;
        }

        .card-body input {
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #bdc3c7;
        }

        .card-body input:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 5px rgba(44, 62, 80, 0.3);
            background-color: #ecf0f1;
        }

        label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 13px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            border: none;
            border-radius: 5px;
            transition: transform 0.2s;
            width: 100%;
            margin-top: 15px;
        }

        .btn-primary:hover {
            transform: scale(1.02);
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        }

        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
            color: white;
        }

        .table thead th {
            padding: 15px;
            font-weight: 600;
            border: none;
        }

        .table tbody tr {
            border-bottom: 1px solid #ecf0f1;
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: #ecf0f1;
        }

        .table tbody td {
            padding: 12px 15px;
            color: #2c3e50;
        }

        .btn-warning {
            background-color: #f39c12;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            font-size: 12px;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-warning:hover {
            background-color: #e67e22;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            border: none;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-left: 5px;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
            text-decoration: none;
            color: white;
        }
    </style>
</head>

<body>
  <h1 class="text-center text-primary">TP Form & Table</h1>
  <div class="container" id="container">
  <div class="row">
    <div class="col-md-8">
 <div class="card">
    <div class="card-header">Liste des personnes</div>
    <div class="card-body">
        <table class="table table-bordered">
    <tr>
      <th>#</th>
      <th>Prénom</th>
      <th>Nom</th>
      <th>Adresse</th>
      <th>Téléphone</th>
      <th>Action</th>
      </tr>
          <?php foreach ($tabPersonnes as $index => $personne) : ?>
          <tr>
              <td><?= $index + 1 ?></td>
              <td><?= $personne['prenom'] ?></td>
              <td><?= $personne['nom'] ?></td>
              <td><?= $personne['adr'] ?></td>
              <td><?= $personne['tel'] ?></td>
              <td>
                <a href="?action=modifier&indice=<?= $index ?>" class="btn btn-warning">Modifier</a>
                <a href="?action=supprimer&indice=<?= $index ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette personne ?');">Supprimer</a>
              </td>
          </tr>
          <?php endforeach; ?>
            </table>
        </div>
    </div>
      </div>
    <div class="col-md-4">
    <div class="card">
        <form method="post">
    <div class="card-header">
        <?php 
            if ($personneEnModification) {
                echo "Modifier une personne";
            } else {
                echo "Ajouter une personne";
            }
        ?>
    </div>
    <div class="card-body">
        <?php if ($personneEnModification) : ?>
            <input type="hidden" name="indice_modif" value="<?= $indiceModification ?>">
        <?php else : ?>
            <input type="hidden" name="indice_modif" value="">
        <?php endif; ?>
        
        <label for="prenom">Prénom :</label>
        <input class="form-control" type="text" name="prenom" id="prenom" value="<?php if ($personneEnModification) { echo $personneEnModification['prenom']; } ?>" required>

        <label for="nom">Nom :</label>
        <input class="form-control" type="text" name="nom" id="nom" value="<?php if ($personneEnModification) { echo $personneEnModification['nom']; } ?>" required>

        <label for="adr">Adresse :</label>
        <input class="form-control" type="text" name="adr" id="adr" value="<?php if ($personneEnModification) { echo $personneEnModification['adr']; } ?>" required>

        <label for="tel">Téléphone :</label>
        <input class="form-control" type="text" name="tel" id="tel" value="<?php if ($personneEnModification) { echo $personneEnModification['tel']; } ?>" required>

        <div class="mt-2">
            <?php 
                if ($personneEnModification) {
                    echo '<button class="btn btn-primary" name="enreg">Mettre à jour</button>';
                    echo '<a href="' . $_SERVER['PHP_SELF'] . '" class="btn btn-secondary">Annuler</a>';
                } else {
                    echo '<button class="btn btn-primary" name="enreg">Enregistrer</button>';
                }
            ?>
        </div>
            </div>
        </form>
    </div>
</div>

  </div>
    </div>
</body>

</html>