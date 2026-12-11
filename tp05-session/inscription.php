<?php
session_start();
require '../config.php';
require '../layout.php';

$erreur = '';
$nom = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp = $_POST['mdp'] ?? '';

    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Le nom et une adresse e-mail valide sont obligatoires.';
    } elseif (strlen($mdp) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
    } else {
        // L'e-mail doit être unique
        $requete = db()->prepare('SELECT id FROM membres WHERE email = ?');
        $requete->execute([$email]);

        if ($requete->fetch()) {
            $erreur = 'Un compte existe déjà avec cette adresse e-mail.';
        } else {
            // On n'enregistre jamais le mot de passe en clair : on stocke son hash
            $requete = db()->prepare('INSERT INTO membres (nom, email, mot_de_passe) VALUES (?, ?, ?)');
            $requete->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);

            header('Location: index.php?info=inscrit');
            exit;
        }
    }
}

entete('TP 05 · Session', 'Créer un compte', 'Le mot de passe est enregistré haché avec password_hash().');
?>

<section class="card narrow">
    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= e($erreur) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required value="<?= e($nom) ?>">
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required value="<?= e($email) ?>">
        </div>
        <div class="field">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required minlength="8">
            <p class="hint">8 caractères minimum.</p>
        </div>
        <button class="btn btn-block">Créer mon compte</button>
    </form>

    <p class="muted">Déjà inscrit ? <a href="index.php">Se connecter</a></p>
</section>

<?php pied(); ?>
