<?php
require_once("../config/db.php");

$id = $_GET['id'];
$req = $pdo->prepare("SELECT * FROM employe WHERE id_emp=?");
$req->execute([$id]);
$emp = $req->fetch();

if ($_POST) {
    $upd = $pdo->prepare("UPDATE employe SET nom=?, prenom=?, date_naissance=? WHERE id_emp=?");
    $upd->execute([$_POST['nom'], $_POST['prenom'], $_POST['date_naissance'], $id]);
    header("Location: liste.php");
}
?>

<h2>Modifier un employé</h2>
<form method="post">
    Nom : <input type="text" name="nom" value="<?= $emp['nom'] ?>"><br>
    Prénom : <input type="text" name="prenom" value="<?= $emp['prenom'] ?>"><br>
    Date : <input type="date" name="date_naissance" value="<?= $emp['date_naissance'] ?>"><br>
    <button type="submit">Modifier</button>
</form>
