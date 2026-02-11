<?php
require_once("../config/db.php");

$req = $pdo->query("SELECT * FROM formation");
$formations = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Liste des formations</h2>
<a href="ajouter.php">Ajouter une formation</a>
<table border="1">
<tr><th>ID</th><th>Nom</th><th>Actions</th></tr>

<?php foreach($formations as $f): ?>
<tr>
    <td><?= $f['id_form'] ?></td>
    <td><?= $f['nom_form'] ?></td>
    <td>
        <a href="modifier.php?id=<?= $f['id_form'] ?>">Modifier</a> |
        <a href="supprimer.php?id=<?= $f['id_form'] ?>">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
