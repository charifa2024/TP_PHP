<?php
session_start();

session_unset();    // vide toutes les variables de session
session_destroy();  // détruit la session sur le serveur

// Supprime aussi le cookie de session dans le navigateur
$parametres = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $parametres['path'], $parametres['domain']);

header('Location: index.php?info=deconnecte');
exit;
