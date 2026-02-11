<?php
// config/db.php
// Configuration de la connexion à la base de données (MySQL / phpMyAdmin)
// Modifiez les valeurs ci-dessous selon votre installation (utilisateur, mot de passe, nom de la BDD).

$DB_HOST = '127.0.0.1';    // ou 'localhost'
$DB_PORT = '3306';         // port MySQL
$DB_NAME = 'gestion_formations';
$DB_USER = 'root';         // par défaut phpMyAdmin → 'root'
$DB_PASS = '';             // mot de passe (vide localement souvent)

// Options PDO
$dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // exceptions en cas d'erreur
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
    // vous pouvez décommenter la ligne suivante pour debug
    // echo "Connexion réussie à {$DB_NAME}";
} catch (PDOException $e) {
    // En production, n'affichez pas directement les détails de l'erreur
    http_response_code(500);
    echo "Erreur de connexion à la base de données. Vérifiez la configuration.";
    // Décommentez la ligne suivante en local uniquement pour debug :
    // echo "\nDétails: " . $e->getMessage();
    exit;
}
