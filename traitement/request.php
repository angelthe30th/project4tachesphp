<?php
include_once "traitement\db.php";
function getUsers(){
    global $pdo;
    $request = "SELECT * FROM users";
    $exe = $pdo -> query($request);
    return $exe -> fetchAll();
}
function addUser ($prenom, $nom, $email, $mot_de_passe){
    global $pdo;
    $request = "INSERT INTO users (prenom, nom, email, password_sha1) VALUES (?, ?, ?, ?)";
    $exe = $pdo -> prepare ($request);
    $exe -> execute ([
        $prenom,
        $nom,
        $email,
        $mot_de_passe
    ]);

}
?>