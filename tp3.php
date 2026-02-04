<?php
// On définit le nom du fichier qui va stocker les tâches
$fichier = 'taches.json';
// Si le fichier n'existe pas, on le crée avec un tableau vide
if (!file_exists($fichier)) {
    file_put_contents($fichier, '[]');
}
//Lit le contenu du fichier JSON transforme le JSON en tableau PHP
$taches = json_decode(file_get_contents($fichier), true);
if (!$taches) $taches = [];
// Messages de confirmation
$message = '';
$type_message = '';

// AJOUTER UNE TÂCHE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//On vérifie si l’action demandée est ajouter.
    if ($_POST['action'] === 'ajouter') {
 //Récupère et nettoie les données du formulaire       
        $titre = trim($_POST['titre']);
        $description = trim($_POST['description']);
        $statut = $_POST['statut'];
//Vérifie que les champs titre et description ne sont pas vides
        if ($titre && $description) {
//Ajoute la nouvelle tâche au tableau des tâches
            $taches[] = [
                'id' => time(),
                'titre' => $titre,
                'description' => $description,
                'statut' => $statut
            ];
//Enregistre le tableau mis à jour dans le fichier JSON
            file_put_contents($fichier, json_encode($taches));
            $message = "Tâche ajoutée avec succès";
            $type_message = "success";
        }
    }

    // SUPPRIMER
    if ($_POST['action'] === 'supprimer') {
        //Récupère l'ID de la tâche à supprimer
        $id = (int)$_POST['id'];
        //Filtre le tableau des tâches pour supprimer celle avec l'ID correspondant
        $taches = array_filter($taches, fn($t) => $t['id'] != $id);
        //Réindexe le tableau pour éviter les trous dans les clés
        $taches = array_values($taches);
        //Enregistre le tableau mis à jour dans le fichier JSON
        file_put_contents($fichier, json_encode(array_values($taches)));
    }

    // MODIFIER UNE TÂCHE
    if ($_POST['action'] === 'modifier') {
        $id = (int)$_POST['id'];
        $titre = trim($_POST['titre']);
        $description = trim($_POST['description']);
        $statut = $_POST['statut'];
        if ($titre && $description) {
            foreach ($taches as &$t) {
                if ($t['id'] == $id) {
                    $t['titre'] = $titre;
                    $t['description'] = $description;
                    $t['statut'] = $statut;
                    break;
                }
            }
            file_put_contents($fichier, json_encode($taches));
            $message = "Tâche modifiée avec succès";
            $type_message = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center mb-4">Gestion des Tâches</h2>

    <!-- FORMULAIRE -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Ajouter une tâche
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="ajouter">

                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="En cours">En cours</option>
                        <option value="Terminée">Terminée</option>
                    </select>
                </div>

                <button class="btn btn-success">Ajouter la tâche</button>
            </form>
        </div>
    </div>

    <!-- LISTE DES TÂCHES -->
    <h4>Liste des tâches</h4>

    <div class="row">
        <?php foreach ($taches as $tache): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5><?= htmlspecialchars($tache['titre']) ?></h5>
                        <p><?= htmlspecialchars($tache['description']) ?></p>

                        <?php if ($tache['statut'] === 'Terminée'): ?>
                            <span class="badge bg-success">Terminée</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">En cours</span>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalModifier<?= $tache['id'] ?>">Modifier</button>

                        <form method="POST">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id" value="<?= $tache['id'] ?>">
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- MODALS POUR MODIFIER -->
    <?php foreach ($taches as $tache): ?>
    <div class="modal fade" id="modalModifier<?= $tache['id'] ?>" tabindex="-1" aria-labelledby="modalModifierLabel<?= $tache['id'] ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalModifierLabel<?= $tache['id'] ?>">Modifier la tâche</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="modifier">
                        <input type="hidden" name="id" value="<?= $tache['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($tache['titre']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" required><?= htmlspecialchars($tache['description']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Statut</label>
                            <select name="statut" class="form-select">
                                <option value="En cours" <?= $tache['statut'] === 'En cours' ? 'selected' : '' ?>>En cours</option>
                                <option value="Terminée" <?= $tache['statut'] === 'Terminée' ? 'selected' : '' ?>>Terminée</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Modifier</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

</div>

</body>
</html>