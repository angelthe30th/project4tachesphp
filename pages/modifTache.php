<?php
include 'includes/functions.php';
$tasks = loadTasks();

foreach ($tasks as &$task) {
    if ($task['id'] === $_GET['id']) {
        if ($task['statut'] === 'terminée') die("<div class='alert alert-danger'>Impossible de modifier une tâche terminée.</div>");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $task['titre'] = $_POST['titre'];
            $task['description'] = $_POST['description'];
            $task['priorite'] = $_POST['priorite'];
            $task['date_limite'] = $_POST['date_limite'];
            $task['responsable'] = $_POST['responsable'];
            saveTasks($tasks);
            header("Location: index.php");
            exit;
        }
?>
<div class="container my-4">
    <h2>✏️ Modifier la tâche</h2>
    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" value="<?= $task['titre'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Responsable</label>
            <input type="text" name="responsable" class="form-control" value="<?= $task['responsable'] ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= $task['description'] ?></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Priorité</label>
            <select name="priorite" class="form-select">
                <option value="basse" <?= $task['priorite']=='basse'?'selected':'' ?>>Basse</option>
                <option value="moyenne" <?= $task['priorite']=='moyenne'?'selected':'' ?>>Moyenne</option>
                <option value="haute" <?= $task['priorite']=='haute'?'selected':'' ?>>Haute</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date limite</label>
            <input type="date" name="date_limite" class="form-control" value="<?= $task['date_limite'] ?>" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary"><i class="fas fa-edit"></i> Modifier</button>
        </div>
    </form>
</div>
<?php
    }
}
?>