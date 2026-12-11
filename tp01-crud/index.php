<?php
session_start();
require '../config.php';
require '../layout.php';

$pdo = db();
$erreur = '';

// CREATE : ajout d'un contact
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Le nom et une adresse e-mail valide sont obligatoires.';
    } else {
        $requete = $pdo->prepare('INSERT INTO contacts (nom, email, telephone) VALUES (?, ?, ?)');
        $requete->execute([$nom, $email, $telephone]);

        $_SESSION['flash'] = "Le contact « $nom » a été ajouté.";
        header('Location: index.php');
        exit;
    }
}

// READ : liste avec recherche et tri
$recherche = trim($_GET['q'] ?? '');

// Les noms de colonnes ne peuvent pas passer en paramètre : on utilise une liste autorisée
$tris = ['nom' => 'nom', 'email' => 'email', 'date' => 'cree_le DESC'];
$tri = in_array($_GET['tri'] ?? '', array_keys($tris), true) ? $_GET['tri'] : 'nom';

$requete = $pdo->prepare('SELECT * FROM contacts WHERE nom LIKE ? OR email LIKE ? ORDER BY ' . $tris[$tri]);
$requete->execute(["%$recherche%", "%$recherche%"]);
$contacts = $requete->fetchAll();

// Message de confirmation laissé par l'ajout, la modification ou la suppression
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Lien d'un en-tête de colonne pour trier le tableau
function lien_tri(string $cle, string $libelle, string $tri, string $recherche): string
{
    $url = '?' . http_build_query(['q' => $recherche, 'tri' => $cle]);
    $actif = $cle === $tri ? ' class="active"' : '';
    return '<a href="' . e($url) . '"' . $actif . '>' . $libelle . ($cle === $tri ? ' ↓' : '') . '</a>';
}

entete('TP 01 · CRUD', 'Gestion des contacts', 'Ajouter, lister, modifier et supprimer des contacts avec PDO et des requêtes préparées.');
?>

<?php if ($message): ?>
    <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($erreur): ?>
    <div class="alert alert-error"><?= e($erreur) ?></div>
<?php endif; ?>

<section class="card">
    <h2>Ajouter un contact</h2>
    <form method="post" class="form">
        <div class="form-row">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required value="<?= e($_POST['nom'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
        </div>
        <div class="field">
            <label for="telephone">Téléphone <span class="optional">(facultatif)</span></label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($_POST['telephone'] ?? '') ?>">
        </div>
        <div><button class="btn">Ajouter le contact</button></div>
    </form>
</section>

<section class="card">
    <div class="card-head">
        <h2>Contacts</h2>
        <span class="muted"><?= count($contacts) ?> résultat(s)</span>
    </div>

    <form method="get" class="toolbar">
        <input type="search" name="q" placeholder="Rechercher par nom ou e-mail…" value="<?= e($recherche) ?>">
        <input type="hidden" name="tri" value="<?= e($tri) ?>">
        <button class="btn btn-light">Rechercher</button>
        <?php if ($recherche !== ''): ?>
            <a class="btn btn-light" href="index.php">Effacer</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th><?= lien_tri('nom', 'Nom', $tri, $recherche) ?></th>
                <th><?= lien_tri('email', 'E-mail', $tri, $recherche) ?></th>
                <th class="col-extra">Téléphone</th>
                <th class="col-extra"><?= lien_tri('date', 'Ajouté le', $tri, $recherche) ?></th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><strong><?= e($contact['nom']) ?></strong></td>
                    <td><?= e($contact['email']) ?></td>
                    <td class="col-extra"><?= e($contact['telephone']) ?: '—' ?></td>
                    <td class="col-extra"><?= date('d/m/Y', strtotime($contact['cree_le'])) ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-light btn-sm" href="modifier.php?id=<?= $contact['id'] ?>">Modifier</a>
                            <form method="post" action="supprimer.php"
                                  onsubmit="return confirm('Supprimer définitivement ce contact ?');">
                                <input type="hidden" name="id" value="<?= $contact['id'] ?>">
                                <button class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$contacts): ?>
                <tr><td colspan="5" class="empty">Aucun contact trouvé.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php pied(); ?>
