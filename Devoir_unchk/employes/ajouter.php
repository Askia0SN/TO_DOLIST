<?php
require_once("../config/db.php");

if ($_POST) {
    $req = $pdo->prepare("INSERT INTO employe(nom, prenom, date_naissance) VALUES (?,?,?)");
    $req->execute([$_POST['nom'], $_POST['prenom'], $_POST['date_naissance']]);
    header("Location: liste.php");
}
?>

<h2>Ajouter un employé</h2>
<form method="post">
    Nom : <input type="text" name="nom"><br>
    Prénom : <input type="text" name="prenom"><br>
    Date de naissance : <input type="date" name="date_naissance"><br>
    <button type="submit">Ajouter</button>
</form>
