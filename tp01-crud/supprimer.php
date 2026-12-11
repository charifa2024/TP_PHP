<?php
session_start();
require '../config.php';

// DELETE : suppression après confirmation (la confirmation est demandée dans index.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requete = db()->prepare('DELETE FROM contacts WHERE id = ?');
    $requete->execute([(int) ($_POST['id'] ?? 0)]);

    if ($requete->rowCount() > 0) {
        $_SESSION['flash'] = 'Le contact a été supprimé.';
    }
}

header('Location: index.php');
exit;
