<?php
include 'includes/functions.php';
$tasks = loadTasks();

foreach ($tasks as &$task) {
    if ($task['id'] === $_GET['id']) {
        if ($task['statut'] === 'à faire') $task['statut'] = 'en cours';
        elseif ($task['statut'] === 'en cours') $task['statut'] = 'terminée';
    }
}
saveTasks($tasks);
header("Location: index.php");