function validerForm() {

var nom = document.forms[0]["nom"].value;

var prenom = document.forms[0]["prenom"].value;

if (nom == "" || prenom == "") {

alert("Veuillez remplir tous les champs");

return false;

}

}

function confirmer() {

return confirm(
"Voulez-vous supprimer cet étudiant ?"
);

}