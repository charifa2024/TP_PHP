<?php
require '../layout.php';

$erreurs = [];  // un message d'erreur par champ invalide
$valeurs = [];  // les valeurs valides, réaffichées en cas d'erreur
$envoye = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nom : obligatoire, lettres, espaces, tirets et apostrophes
    $nom = trim(filter_input(INPUT_POST, 'nom') ?? '');
    if ($nom === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (!preg_match("/^[\p{L} '-]{2,50}$/u", $nom)) {
        $erreurs['nom'] = 'Entre 2 et 50 lettres (espaces, tirets et apostrophes acceptés).';
    } else {
        $valeurs['nom'] = $nom;
    }

    // E-mail : obligatoire et au bon format
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    if ($email === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erreurs['email'] = "Cette adresse e-mail n'est pas valide (exemple : nom@domaine.ma).";
    } else {
        $valeurs['email'] = $email;
    }

    // Téléphone : facultatif, 10 chiffres commençant par 05, 06 ou 07
    $telephone = preg_replace('/\s+/', '', filter_input(INPUT_POST, 'telephone') ?? '');
    if ($telephone !== '' && !preg_match('/^0[5-7][0-9]{8}$/', $telephone)) {
        $erreurs['telephone'] = 'Format attendu : 06 12 34 56 78.';
    } else {
        $valeurs['telephone'] = $telephone;
    }

    // Mot de passe : 8 caractères minimum avec majuscule, minuscule et chiffre
    $mdp = filter_input(INPUT_POST, 'mdp') ?? '';
    if (strlen($mdp) < 8 || !preg_match('/[A-Z]/', $mdp) || !preg_match('/[a-z]/', $mdp) || !preg_match('/[0-9]/', $mdp)) {
        $erreurs['mdp'] = 'Au moins 8 caractères, dont une majuscule, une minuscule et un chiffre.';
    } elseif ($mdp !== (filter_input(INPUT_POST, 'confirmation') ?? '')) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
    }

    // Règlement : case obligatoire
    if (filter_input(INPUT_POST, 'reglement') === null) {
        $erreurs['reglement'] = 'Vous devez accepter le règlement.';
    }

    $envoye = empty($erreurs);
}

// Affiche le message d'erreur sous un champ
function erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<p class="field-error">' . e($erreurs[$champ]) . '</p>' : '';
}

// Ajoute la classe « invalid » à un champ en erreur
function classe(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? 'field invalid' : 'field';
}

entete('TP 04 · Formulaire', 'Inscription', 'Tous les champs sont vérifiés côté serveur avant d’afficher le récapitulatif.');
?>

<section class="card narrow">
    <?php if ($envoye): ?>
        <div class="alert alert-success">Inscription validée, merci <?= e($valeurs['nom']) ?> !</div>
        <h2>Récapitulatif</h2>
        <dl class="recap">
            <dt>Nom</dt>
            <dd><?= e($valeurs['nom']) ?></dd>
            <dt>E-mail</dt>
            <dd><?= e($valeurs['email']) ?></dd>
            <dt>Téléphone</dt>
            <dd><?= $valeurs['telephone'] !== '' ? e($valeurs['telephone']) : '—' ?></dd>
            <dt>Mot de passe</dt>
            <dd>•••••••• (jamais affiché)</dd>
        </dl>
        <a class="btn btn-light" href="index.php">Nouvelle inscription</a>
    <?php else: ?>
        <?php if ($erreurs): ?>
            <div class="alert alert-error">Le formulaire contient <?= count($erreurs) ?> erreur(s).</div>
        <?php endif; ?>

        <!-- novalidate : on laisse le serveur faire toutes les vérifications -->
        <form method="post" class="form" novalidate>
            <div class="<?= classe($erreurs, 'nom') ?>">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" value="<?= e($valeurs['nom'] ?? '') ?>">
                <?= erreur($erreurs, 'nom') ?>
            </div>

            <div class="<?= classe($erreurs, 'email') ?>">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= e($valeurs['email'] ?? '') ?>">
                <?= erreur($erreurs, 'email') ?>
            </div>

            <div class="<?= classe($erreurs, 'telephone') ?>">
                <label for="telephone">Téléphone <span class="optional">(facultatif)</span></label>
                <input type="tel" id="telephone" name="telephone" value="<?= e($valeurs['telephone'] ?? '') ?>" placeholder="06 12 34 56 78">
                <?= erreur($erreurs, 'telephone') ?>
            </div>

            <div class="form-row">
                <div class="<?= classe($erreurs, 'mdp') ?>">
                    <label for="mdp">Mot de passe</label>
                    <input type="password" id="mdp" name="mdp">
                    <?= erreur($erreurs, 'mdp') ?>
                </div>
                <div class="<?= classe($erreurs, 'confirmation') ?>">
                    <label for="confirmation">Confirmation</label>
                    <input type="password" id="confirmation" name="confirmation">
                    <?= erreur($erreurs, 'confirmation') ?>
                </div>
            </div>
            <p class="hint">8 caractères minimum, avec une majuscule, une minuscule et un chiffre.</p>

            <div class="<?= classe($erreurs, 'reglement') ?>">
                <label class="check">
                    <input type="checkbox" name="reglement" value="1" <?= isset($_POST['reglement']) ? 'checked' : '' ?>>
                    J’accepte le règlement
                </label>
                <?= erreur($erreurs, 'reglement') ?>
            </div>

            <button class="btn btn-block">S’inscrire</button>
        </form>
    <?php endif; ?>
</section>

<?php pied(); ?>
