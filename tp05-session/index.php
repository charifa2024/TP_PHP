<?php
session_start();
require '../config.php';
require '../layout.php';

// Déjà connecté : on va directement au profil
if (isset($_SESSION['membre'])) {
    header('Location: profil.php');
    exit;
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    $requete = db()->prepare('SELECT * FROM membres WHERE email = ?');
    $requete->execute([$email]);
    $membre = $requete->fetch();

    // password_verify compare le mot de passe saisi avec le hash enregistré
    if ($membre && password_verify($mdp, $membre['mot_de_passe'])) {
        session_regenerate_id(true); // nouvel identifiant de session après la connexion

        $_SESSION['membre'] = [
            'id' => $membre['id'],
            'nom' => $membre['nom'],
            'email' => $membre['email'],
            'inscrit_le' => $membre['inscrit_le'],
        ];

        header('Location: profil.php');
        exit;
    }

    $erreur = 'E-mail ou mot de passe incorrect.';
}

// Messages envoyés par les autres pages (liste fixe, rien n'est affiché tel quel)
$infos = [
    'inscrit' => 'Votre compte a été créé. Vous pouvez vous connecter.',
    'prive' => 'Connectez-vous pour accéder à votre espace membre.',
    'deconnecte' => 'Vous êtes déconnecté. À bientôt !',
];
$info = $infos[$_GET['info'] ?? ''] ?? '';

entete('TP 05 · Session', 'Connexion', 'Espace membre protégé par une session PHP.');
?>

<section class="card narrow">
    <?php if ($info): ?>
        <div class="alert alert-info"><?= e($info) ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= e($erreur) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required value="<?= e($email) ?>">
        </div>
        <div class="field">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required>
        </div>
        <button class="btn btn-block">Se connecter</button>
    </form>

    <p class="muted">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</section>

<?php pied(); ?>
