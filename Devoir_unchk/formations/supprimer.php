<?php
require_once("../config/db.php");

$id = $_GET['id'];
$req = $pdo->prepare("DELETE FROM formation WHERE id_form=?");
$req->execute([$id]);

header("Location: liste.php");
