<?php
require 'layout.php';

// Les six TP : chaque branche Git ajoute le dossier de son TP
$tps = [
    'tp01-crud'       => ['TP 01', 'CRUD', 'Ajouter, lister, rechercher, modifier et supprimer des contacts.'],
    'tp02-captcha'    => ['TP 02', 'CAPTCHA', 'Bloquer les envois automatiques avec un code à recopier.'],
    'tp03-chat'       => ['TP 03', 'Chat', 'Un salon de discussion en direct avec pseudo et horodatage.'],
    'tp04-formulaire' => ['TP 04', 'Formulaire', "Un formulaire d'inscription vérifié côté serveur."],
    'tp05-session'    => ['TP 05', 'Session', 'Connexion, espace membre privé et déconnexion.'],
    'tp06-upload'     => ['TP 06', 'Upload', 'Envoyer, afficher, télécharger et supprimer des fichiers.'],
];

entete(
    'Développement web dynamique',
    'Travaux pratiques PHP & MySQL',
    'Six ateliers pour pratiquer le PHP côté serveur et la base de données MySQL. Chaque TP se trouve dans sa propre branche Git.',
    ''
);
?>
<div class="tp-grid">
    <?php foreach ($tps as $dossier => [$numero, $titre, $texte]): ?>
        <?php if (is_dir(__DIR__ . '/' . $dossier)): ?>
            <a class="tp-card" href="<?= $dossier ?>/">
                <span class="num"><?= $numero ?></span>
                <h3><?= $titre ?></h3>
                <p><?= e($texte) ?></p>
                <span class="tag">Ouvrir le TP →</span>
            </a>
        <?php else: ?>
            <div class="tp-card absent">
                <span class="num"><?= $numero ?></span>
                <h3><?= $titre ?></h3>
                <p><?= e($texte) ?></p>
                <span class="tag">git checkout <?= $dossier ?></span>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<?php pied(); ?>
