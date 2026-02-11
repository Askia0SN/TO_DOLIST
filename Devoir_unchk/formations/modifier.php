<?php
require_once("../config/db.php");

$id = $_GET['id'];
$req = $pdo->prepare("SELECT * FROM formation WHERE id_form=?");
$req->execute([$id]);
$formation = $req->fetch();

if ($_POST) {
    $upd = $pdo->prepare("UPDATE formation SET nom_form=? WHERE id_form=?");
    $upd->execute([$_POST['nom_form'], $id]);
    header("Location: liste.php");
}
?>

<h2>Modifier une formation</h2>
<form method="post">
    Nom formation : <input type="text" name="nom_form" value="<?= $formation['nom_form'] ?>"><br>
    <button type="submit">Modifier</button>
</form>
