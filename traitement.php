<?php

try {
    $db = new PDO(
        'mysql:host=127.0.0.1;dbname=gestion_etudiant;charset=utf8',
        'root',
        ''
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}

// récupérer filières
$filiere = $db->query("SELECT * FROM filieres")->fetchAll();

// récupérer étudiants (jointure correcte)
$etudiants = $db->query("
    SELECT 
        etudiants.id,
        etudiants.nom,
        etudiants.prenom,
        filieres.nom AS filiere
    FROM etudiants
    JOIN filieres ON etudiants.id_filiere = filieres.id
")->fetchAll(PDO::FETCH_ASSOC);

// INSERT (seulement si formulaire envoyé)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $id_filiere = $_POST['id_filiere'];

    $sql = "INSERT INTO etudiants (nom, prenom, id_filiere) VALUES (?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$nom, $prenom, $id_filiere]);

    header("Location: index.php");
    exit;
}

?>