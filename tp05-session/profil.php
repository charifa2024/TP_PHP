<?php
session_start();
require '../layout.php';

// Page privée : un visiteur non connecté est renvoyé vers la connexion
if (!isset($_SESSION['membre'])) {
    header('Location: index.php?info=prive');
    exit;
}

$membre = $_SESSION['membre'];
$initiale = mb_strtoupper(mb_substr($membre['nom'], 0, 1));

entete('TP 05 · Session', 'Bonjour ' . $membre['nom'] . ' !', 'Bienvenue dans votre espace membre.');
?>

<section class="card narrow">
    <div class="profile">
        <div class="avatar"><?= e($initiale) ?></div>
        <div>
            <h2><?= e($membre['nom']) ?></h2>
            <span class="muted"><?= e($membre['email']) ?></span>
        </div>
    </div>

    <dl class="recap">
        <dt>Membre n°</dt>
        <dd><?= (int) $membre['id'] ?></dd>
        <dt>Inscrit le</dt>
        <dd><?= date('d/m/Y', strtotime($membre['inscrit_le'])) ?></dd>
        <dt>Statut</dt>
        <dd>Connecté</dd>
    </dl>

    <a class="btn btn-danger btn-block" href="deconnexion.php">Se déconnecter</a>
</section>

<?php pied(); ?>
