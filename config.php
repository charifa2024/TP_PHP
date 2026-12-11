<?php
// Paramètres de connexion MySQL (XAMPP : utilisateur root sans mot de passe)
const DB_HOST = 'localhost';
const DB_NAME = 'tp_php';
const DB_USER = 'root';
const DB_PASS = '';

// Renvoie la connexion PDO (créée une seule fois)
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Connexion à MySQL impossible : démarrez MySQL et importez le fichier database.sql du TP.');
        }
    }

    return $pdo;
}
