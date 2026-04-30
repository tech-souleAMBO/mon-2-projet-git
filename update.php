<?php

require_once 'traitement.php';

$id = $_POST['id'];

$nom = $_POST['nom'];

$prenom = $_POST['prenom'];

$id_filiere = $_POST['id_filiere'];


$sql = "UPDATE etudiants SET nom=?, prenom=?, id_filiere=? WHERE id=?";

$stmt = $db->prepare($sql);

$stmt->execute([ $nom, $prenom, $id_filiere, $id ]);

header("Location: index.php");

?>