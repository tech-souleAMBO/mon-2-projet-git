<?php

require_once 'traitement.php';

$id = $_GET['id'];

$sql = "DELETE FROM etudiants
WHERE id=?";

$stmt = $db->prepare($sql);

$stmt->execute([$id]);

header("Location: index.php");

?>