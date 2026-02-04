<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionnaire de Tâches - Mini Projet PHP L2 IAGE-GDA 2026</title>
    <link href="Style CSS/bootstrap.CSS" rel="stylesheet">
    <link href="Style CSS/style.css" rel="stylesheet">
    <style>
        .statut-a-faire { color: #dc3545; }
        .statut-en-cours { color: #ffc107; }
        .statut-terminee { color: #28a745; }
        .priorite-basse { background-color: #d4edda; }
        .priorite-moyenne { background-color: #fff3cd; }
        .priorite-haute { background-color: #f8d7da; }
        .alerte-retard { border-left: 5px solid #dc3545; }
        .stats-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Gestionnaire de Tâches</h1>

        <?php
        $fichierTaches = 'taches.json';

        // Fonction pour lire les tâches
        function lireTaches($fichier) {
            if (file_exists($fichier)) {
                $contenu = file_get_contents($fichier);
                return json_decode($contenu, true) ?: [];
            }
            return [];
        }

        // Fonction pour sauvegarder les tâches
        function sauvegarderTaches($fichier, $taches) {
            file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        // Charger les tâches
        $taches = lireTaches($fichierTaches);

        // Générer un nouvel ID
        function genererId($taches) {
            $ids = array_column($taches, 'id');
            return empty($ids) ? 1 : max($ids) + 1;
        }

        // Ajouter une tâche
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
            $nouvelleTache = [
                'id' => genererId($taches),
                'titre' => trim($_POST['titre']),
                'description' => trim($_POST['description']),
                'priorite' => $_POST['priorite'],
                'statut' => 'à faire',
                'date_creation' => date('Y-m-d H:i:s'),
                'date_limite' => $_POST['date_limite']
            ];
            $taches[] = $nouvelleTache;
            sauvegarderTaches($fichierTaches, $taches);
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Changer le statut
        if (isset($_GET['changer_statut']) && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            foreach ($taches as &$tache) {
                if ($tache['id'] === $id) {
                    if ($tache['statut'] === 'à faire') {
                        $tache['statut'] = 'en cours';
                    } elseif ($tache['statut'] === 'en cours') {
                        $tache['statut'] = 'terminée';
                    }
                    break;
                }
            }
            sauvegarderTaches($fichierTaches, $taches);
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Supprimer une tâche
        if (isset($_GET['supprimer']) && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $taches = array_filter($taches, function($tache) use ($id) {
                return $tache['id'] !== $id;
            });
            sauvegarderTaches($fichierTaches, $taches);
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Filtrage et recherche
        $tachesFiltrees = $taches;
        $recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
        $filtreStatut = isset($_GET['filtre_statut']) ? $_GET['filtre_statut'] : '';
        $filtrePriorite = isset($_GET['filtre_priorite']) ? $_GET['filtre_priorite'] : '';

        if (!empty($recherche)) {
            $tachesFiltrees = array_filter($tachesFiltrees, function($tache) use ($recherche) {
                return stripos($tache['titre'], $recherche) !== false || stripos($tache['description'], $recherche) !== false;
            });
        }

        if (!empty($filtreStatut)) {
            $tachesFiltrees = array_filter($tachesFiltrees, function($tache) use ($filtreStatut) {
                return $tache['statut'] === $filtreStatut;
            });
        }

        if (!empty($filtrePriorite)) {
            $tachesFiltrees = array_filter($tachesFiltrees, function($tache) use ($filtrePriorite) {
                return $tache['priorite'] === $filtrePriorite;
            });
        }

        // Fonction pour vérifier si une tâche est en retard
        function estEnRetard($tache) {
            return $tache['statut'] !== 'terminée' && strtotime($tache['date_limite']) < time();
        }

        // Statistiques
        $totalTaches = count($taches);
        $tachesTerminees = count(array_filter($taches, function($t) { return $t['statut'] === 'terminée'; }));
        $pourcentageTerminees = $totalTaches > 0 ? round(($tachesTerminees / $totalTaches) * 100, 2) : 0;
        $tachesEnRetard = count(array_filter($taches, 'estEnRetard'));
        ?>

        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <h5>Total des tâches</h5>
                    <h2><?php echo $totalTaches; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h5>Tâches terminées</h5>
                    <h2><?php echo $tachesTerminees; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h5>% Terminées</h5>
                    <h2><?php echo $pourcentageTerminees; ?>%</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h5>Tâches en retard</h5>
                    <h2><?php echo $tachesEnRetard; ?></h2>
                </div>
            </div>
        </div>

        <!-- Formulaire d'ajout -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Ajouter une nouvelle tâche</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre</label>
                                <input type="text" class="form-control" id="titre" name="titre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="priorite" class="form-label">Priorité</label>
                                <select class="form-control" id="priorite" name="priorite" required>
                                    <option value="basse">Basse</option>
                                    <option value="moyenne">Moyenne</option>
                                    <option value="haute">Haute</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="date_limite" class="form-label">Date limite</label>
                        <input type="datetime-local" class="form-control" id="date_limite" name="date_limite" required>
                    </div>
                    <button type="submit" name="ajouter" class="btn btn-primary">Ajouter la tâche</button>
                </form>
            </div>
        </div>

        <!-- Recherche et filtrage -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="recherche" placeholder="Rechercher par titre ou description" value="<?php echo htmlspecialchars($recherche); ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="filtre_statut">
                            <option value="">Tous les statuts</option>
                            <option value="à faire" <?php echo $filtreStatut === 'à faire' ? 'selected' : ''; ?>>À faire</option>
                            <option value="en cours" <?php echo $filtreStatut === 'en cours' ? 'selected' : ''; ?>>En cours</option>
                            <option value="terminée" <?php echo $filtreStatut === 'terminée' ? 'selected' : ''; ?>>Terminée</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="filtre_priorite">
                            <option value="">Toutes les priorités</option>
                            <option value="basse" <?php echo $filtrePriorite === 'basse' ? 'selected' : ''; ?>>Basse</option>
                            <option value="moyenne" <?php echo $filtrePriorite === 'moyenne' ? 'selected' : ''; ?>>Moyenne</option>
                            <option value="haute" <?php echo $filtrePriorite === 'haute' ? 'selected' : ''; ?>>Haute</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary w-100">Filtrer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des tâches -->
        <div class="card">
            <div class="card-header">
                <h5>Liste des tâches</h5>
            </div>
            <div class="card-body">
                <?php if (empty($tachesFiltrees)): ?>
                    <p class="text-center">Aucune tâche trouvée.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <th>Priorité</th>
                                    <th>Statut</th>
                                    <th>Date limite</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tachesFiltrees as $tache): ?>
                                    <tr class="priorite-<?php echo $tache['priorite']; ?> <?php echo estEnRetard($tache) ? 'alerte-retard' : ''; ?>">
                                        <td><?php echo $tache['id']; ?></td>
                                        <td><?php echo htmlspecialchars($tache['titre']); ?></td>
                                        <td><?php echo htmlspecialchars($tache['description']); ?></td>
                                        <td><?php echo ucfirst($tache['priorite']); ?></td>
                                        <td>
                                            <span class="statut-<?php echo str_replace(' ', '-', $tache['statut']); ?>">
                                                <?php echo ucfirst($tache['statut']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($tache['date_limite'])); ?></td>
                                        <td>
                                            <?php if ($tache['statut'] !== 'terminée'): ?>
                                                <a href="?changer_statut=1&id=<?php echo $tache['id']; ?>" class="btn btn-sm btn-warning">Changer statut</a>
                                            <?php endif; ?>
                                            <a href="?supprimer=1&id=<?php echo $tache['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')">Supprimer</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>