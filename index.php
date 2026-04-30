<?php
     require_once 'traitement.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Gestion étudiants</title>

<link rel="stylesheet" href="assets/style.css">

<script src="assets/script.js"></script>
</head>

<body>

<h2>Ajouter un étudiant</h2>

<form action="traitement.php" method="POST"
onsubmit="return validerForm()">

<input type="text" name="nom" placeholder= " Entrez votres nom"><br><br>

<input type="text" name="prenom" placeholder= " Entrez votres Prenom">

Filiere : <select name="id_filiere">

<?php
foreach ($filiere as $f) {

echo "<option value='".$f['id']."'>".$f['nom']."</option>";
}
?>

</select><br><br>

<button type="submit"> Ajouter </button>
</form>
<h2>Liste des étudiants</h2>

<table>
<tr>
<th>Nom</th>
<th>Prénom</th>
<th>Filière</th>
<th>Action</th>

</tr>

<?php

foreach ($etudiants as $e) {

echo "<tr>";

echo "<td>".$e['nom']."</td>";
echo "<td>".$e['prenom']."</td>";
echo "<td>".$e['filiere']."</td>";

echo "<td>

<a href='index.php?edit=".$e['id']."'>
Modifier
</a>

<a href='delete.php?id=".$e['id']."'
onclick='return confirmer()'>
Supprimer
</a>

</td>";

echo "</tr>";

}

?>

</table>

</body>

</html>