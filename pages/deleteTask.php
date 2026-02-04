<?php
include 'includes/functions.php';
$tasks = loadTasks();
$tasks = array_filter($tasks, fn($t) => $t['id'] !== $_GET['id']);
saveTasks($tasks);
echo "<div class='alert alert-warning'>🗑️ Tâche supprimée ! <a href='index.php' class='btn btn-light'>Retour</a></div>";