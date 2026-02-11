<?php
require_once("../config/db.php");

if ($_POST) {
    $req = $pdo->prepare("INSERT INTO formation(nom_form) VALUES (?)");
    $req->execute([$_POST['nom_form']]);
    header("Location: liste.php");
}
?>

<h2>Ajouter une formation</h2>
<form method="post">
    Nom formation : <input type="text" name="nom_form"><br>
    <button type="submit">Ajouter</button>
</form>
