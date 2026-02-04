<?php
include '../includes/functions.php';
include_once("../includes/header.php");
include_once("../includes/navbar.php");
include_once("../includes/sidebar.php");
$DOSSIER_PUBLIC = "http://localhost/PHP_L2GL/Projet4Taches/public/";

include_once '../includes/navbar.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

if (file_exists("../pages/$page.php")) {
    include_once "../pages/$page.php";
} else {
    echo "<div class='container my-5'>
            <div class='alert alert-danger text-center'>
                🚨 Erreur : la page <strong>$page</strong> n'existe pas.
            </div>
          </div>";
}



$tasks = loadTasks();

// Recherche et filtres
if (!empty($_GET['search'])) {
    $tasks = array_filter($tasks, function($t) {
        return stripos($t['titre'], $_GET['search']) !== false ||
               stripos($t['description'], $_GET['search']) !== false;
    });
}
if (!empty($_GET['statut'])) {
    $tasks = array_filter($tasks, fn($t) => $t['statut'] === $_GET['statut']);
}
if (!empty($_GET['priorite'])) {
    $tasks = array_filter($tasks, fn($t) => $t['priorite'] === $_GET['priorite']);
}
include_once ('../includes/footer.php');
?>

<div class="container my-4">
    <h1 class="mb-4 text-center">📋 Liste des tâches</h1>

    <!-- Formulaire recherche/filtre -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Recherche...">
        </div>
        <div class="col-md-3">
            <select name="statut" class="form-select">
                <option value="">-- Statut --</option>
                <option value="à faire">À faire</option>
                <option value="en cours">En cours</option>
                <option value="terminée">Terminée</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="priorite" class="form-select">
                <option value="">-- Priorité --</option>
                <option value="basse">Basse</option>
                <option value="moyenne">Moyenne</option>
                <option value="haute">Haute</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filtrer</button>
        </div>
    </form>

    <!-- Boutons d’action -->
    <div class="mb-3 d-flex gap-2">
        <a href="add.php" class="btn btn-success"><i class="fas fa-plus"></i> Ajouter une tâche</a>
        <a href="dashboard.php" class="btn btn-info"><i class="fas fa-chart-bar"></i> Tableau de bord</a>
    </div>

    <!-- Tableau Bootstrap -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date limite</th>
                    <th>Responsable</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tasks as $task): 
                $isLate = ($task['statut'] != 'terminée' && $task['date_limite'] < date('Y-m-d'));
            ?>
                <tr class="<?= $isLate ? 'table-danger' : ($task['statut']=='à faire'?'table-warning':($task['statut']=='en cours'?'table-info':'table-success')) ?>">
                    <td><?= htmlspecialchars($task['titre']) ?></td>
                    <td><?= ucfirst($task['priorite']) ?></td>
                    <td>
                        <?= $task['statut'] ?>
                        <a href="status.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-secondary ms-2"><i class="fas fa-sync"></i></a>
                    </td>
                    <td>
                        <?= $task['date_limite'] ?>
                        <?php if ($isLate): ?> <span class="badge bg-danger">⚠️ En retard</span> <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($task['responsable']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                        <a href="delete.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette tâche ?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>