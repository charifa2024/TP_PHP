<?php
session_start();
require '../layout.php';

// Crée un nouveau code de 6 caractères et le garde en session
// (sans 0, O, 1, l et I pour éviter les confusions)
function nouveau_captcha(): void
{
    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    $code = '';
    for ($i = 0; $i < 6; $i++) {
        $code .= $caracteres[random_int(0, strlen($caracteres) - 1)];
    }
    $_SESSION['captcha'] = $code;
}

// Bouton « Nouveau code » ou première visite : on génère un code
if (isset($_GET['nouveau']) || !isset($_SESSION['captcha'])) {
    nouveau_captcha();
}

$nom = trim($_POST['nom'] ?? '');
$message = trim($_POST['message'] ?? '');
$erreur = '';
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['captcha'] ?? '') !== $_SESSION['captcha']) {
        // Comparaison stricte : les majuscules et minuscules comptent
        $erreur = 'Code incorrect. Un nouveau code a été généré, réessayez.';
        nouveau_captcha();
    } elseif ($nom === '' || $message === '') {
        $erreur = 'Le nom et le message sont obligatoires.';
        nouveau_captcha();
    } else {
        // Code correct : le formulaire peut être traité
        $succes = true;
        nouveau_captcha(); // un code ne sert qu'une seule fois
    }
}

entete('TP 02 · CAPTCHA', 'Formulaire protégé', 'Le message n’est traité que si le code affiché est recopié exactement.');
?>

<section class="card narrow">
    <?php if ($succes): ?>
        <div class="alert alert-success">Vérification réussie, votre message a bien été envoyé.</div>
        <dl class="recap">
            <dt>Nom</dt>
            <dd><?= e($nom) ?></dd>
            <dt>Message</dt>
            <dd><?= nl2br(e($message)) ?></dd>
        </dl>
        <a class="btn btn-light" href="index.php">Envoyer un autre message</a>
    <?php else: ?>
        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php" class="form">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>">
            </div>
            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message"><?= e($message) ?></textarea>
            </div>

            <div class="field">
                <label for="captcha">Recopiez le code</label>
                <div class="captcha">
                    <div class="captcha-code">
                        <?php foreach (str_split($_SESSION['captcha']) as $lettre): ?>
                            <span style="transform: rotate(<?= random_int(-25, 25) ?>deg) translateY(<?= random_int(-4, 4) ?>px)"><?= e($lettre) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <a class="btn btn-light btn-sm" href="index.php?nouveau=1">↻ Nouveau code</a>
                </div>
                <input type="text" id="captcha" name="captcha" autocomplete="off" placeholder="6 caractères">
                <p class="hint">Attention aux majuscules et aux minuscules.</p>
            </div>

            <button class="btn btn-block">Envoyer</button>
        </form>
    <?php endif; ?>
</section>

<?php pied(); ?>
