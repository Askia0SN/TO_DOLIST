<?php
// Autoriser uniquement les origines de votre front-end (remplacez par l'URL de votre front-end)
header("Access-Control-Allow-Origin: *");
// Méthodes HTTP autorisées
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// En-têtes personnalisés autorisés dans les requêtes HTTP
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Si la requête est une pré-vérification OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); // Indique que tout est OK
    exit;
}

require_once '../api/routes.php';
