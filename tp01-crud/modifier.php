<?php
session_start();
require '../config.php';
require '../layout.php';

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);

// On récupère le contact à modifier
$requete = $pdo->prepare('SELECT * FROM contacts WHERE id = ?');
$requete->execute([$id]);
$contact = $requete->fetch();

if (!$contact) {
    header('Location: index.php');
    exit;
}

$erreur = '';

// UPDATE : enregistrement des modifications
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact['nom'] = trim($_POST['nom'] ?? '');
    $contact['email'] = trim($_POST['email'] ?? '');
    $contact['telephone'] = trim($_POST['telephone'] ?? '');

    if ($contact['nom'] === '' || !filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Le nom et une adresse e-mail valide sont obligatoires.';
    } else {
        $requete = $pdo->prepare('UPDATE contacts SET nom = ?, email = ?, telephone = ? WHERE id = ?');
        $requete->execute([$contact['nom'], $contact['email'], $contact['telephone'], $id]);

        $_SESSION['flash'] = 'Le contact a été modifié.';
        header('Location: index.php');
        exit;
    }
}

entete('TP 01 · CRUD', 'Modifier un contact', 'Le formulaire est pré-rempli avec les valeurs enregistrées.');
?>

<section class="card narrow">
    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= e($erreur) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required value="<?= e($contact['nom']) ?>">
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required value="<?= e($contact['email']) ?>">
        </div>
        <div class="field">
            <label for="telephone">Téléphone <span class="optional">(facultatif)</span></label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($contact['telephone']) ?>">
        </div>
        <div class="actions">
            <button class="btn">Enregistrer</button>
            <a class="btn btn-light" href="index.php">Annuler</a>
        </div>
    </form>
</section>

<?php pied(); ?>
