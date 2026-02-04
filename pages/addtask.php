<?php
include 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tasks = loadTasks();

    $newTask = [
        "id" => uniqid(),
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "priorite" => $_POST['priorite'],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d H:i:s"),
        "date_limite" => $_POST['date_limite'],
        "responsable" => $_POST['responsable']
    ];

    $tasks[] = $newTask;
    saveTasks($tasks);

    echo "<div class='alert alert-success'>✅ Tâche ajoutée avec succès ! <a href='index.php' class='btn btn-light'>Voir les tâches</a></div>";
}
?>

<div class="container my-4">
    <h2>Ajouter une tâche</h2>
    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Responsable</label>
            <input type="text" name="responsable" class="form-control" required>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Priorité</label>
            <select name="priorite" class="form-select">
                <option value="basse">Basse</option>
                <option value="moyenne">Moyenne</option>
                <option value="haute">Haute</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date limite</label>
            <input type="date" name="date_limite" class="form-control" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Enregistrer</button>
        </div>
    </form>
</div>