<?php
require_once("../config/db.php");

$req = $pdo->query("SELECT * FROM diplome");
$diplomes = $req->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des diplômes</h2>

<table border="1">
<tr><th>ID</th><th>Libellé</th></tr>

<?php foreach($diplomes as $d): ?>
<tr>
    <td><?= $d['id_dip'] ?></td>
    <td><?= $d['libelle'] ?></td>
</tr>
<?php endforeach; ?>
</table>
