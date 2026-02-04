<?php
include_once '../includes/functions.php';
$tasks = loadTasks();

$total = count($tasks);
$done = count(array_filter($tasks, fn($t) => $t['statut']=='terminée'));
$late = count(array_filter($tasks, fn($t) => $t['statut']!='terminée' && $t['date_limite'] < date('Y-m-d')));
$percent = $total > 0 ? round(($done / $total) * 100, 2) : 0;
?>

<div class="container my-4">
    <h1 class="mb-4">📊 Tableau de bord</h1>
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Total : <?= $total ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Terminées : <?= $done ?> (<?= $percent ?>%)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">En retard : <?= $late ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">À faire / En cours : <?= $total - $done ?></div>
            </div>
        </div>
    </div>
</div>