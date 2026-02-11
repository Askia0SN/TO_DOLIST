<?php
require_once("../config/db.php");

$req = $pdo->query("SELECT * FROM employe");
$employes = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Liste des employés</h2>
<a href="ajouter.php">Ajouter un employé</a>
<table border="1">
<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Date</th><th>Actions</th></tr>

<?php foreach($employes as $e): ?>
<tr>
    <td><?= $e['id_emp'] ?></td>
    <td><?= $e['nom'] ?></td>
    <td><?= $e['prenom'] ?></td>
    <td><?= $e['date_naissance'] ?></td>
    <td>
        <a href="modifier.php?id=<?= $e['id_emp'] ?>">Modifier</a> |
        <a href="supprimer.php?id=<?= $e['id_emp'] ?>">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
