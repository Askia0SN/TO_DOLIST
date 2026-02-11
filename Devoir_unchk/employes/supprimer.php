<?php
require_once("../config/db.php");

$id = $_GET['id'];
$req = $pdo->prepare("DELETE FROM employe WHERE id_emp=?");
$req->execute([$id]);

header("Location: liste.php");
