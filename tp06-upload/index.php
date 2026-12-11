<?php
session_start();
require '../layout.php';

const DOSSIER = __DIR__ . '/uploads/';
const TAILLE_MAX = 2 * 1024 * 1024; // 2 Mo

// Extensions autorisées et type MIME attendu pour chacune
$autorises = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'pdf' => 'application/pdf',
    'txt' => 'text/plain',
];

// Message pour chaque code d'erreur de $_FILES
$erreurs_envoi = [
    UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale acceptée par le serveur.',
    UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale de 2 Mo.',
    UPLOAD_ERR_PARTIAL => "Le fichier n'a été envoyé qu'en partie, réessayez.",
    UPLOAD_ERR_NO_FILE => "Aucun fichier n'a été choisi.",
    UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire du serveur est introuvable.',
    UPLOAD_ERR_CANT_WRITE => "Le serveur n'a pas pu écrire le fichier.",
    UPLOAD_ERR_EXTENSION => 'Une extension PHP a bloqué l’envoi.',
];

$erreur = '';

// Envoi d'un fichier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichier'])) {
    $fichier = $_FILES['fichier'];
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        $erreur = $erreurs_envoi[$fichier['error']] ?? 'Erreur inconnue pendant l’envoi.';
    } elseif ($fichier['size'] > TAILLE_MAX) {
        $erreur = 'Le fichier dépasse la taille maximale de 2 Mo.';
    } elseif (!isset($autorises[$extension])) {
        $erreur = 'Format refusé. Formats acceptés : ' . implode(', ', array_keys($autorises)) . '.';
    } elseif (mime_content_type($fichier['tmp_name']) !== $autorises[$extension]) {
        // Le vrai type du fichier est lu dans son contenu, pas dans son nom
        $erreur = "Le contenu du fichier ne correspond pas à l'extension .$extension.";
    } else {
        // Nom unique : préfixe aléatoire + nom d'origine nettoyé
        $base = strtolower(pathinfo($fichier['name'], PATHINFO_FILENAME));
        $base = trim(preg_replace('/[^a-z0-9]+/', '-', $base), '-') ?: 'fichier';
        $nouveau_nom = bin2hex(random_bytes(4)) . '-' . substr($base, 0, 40) . '.' . $extension;

        if (move_uploaded_file($fichier['tmp_name'], DOSSIER . $nouveau_nom)) {
            $_SESSION['flash'] = 'Fichier envoyé avec succès.';
            header('Location: index.php');
            exit;
        }
        $erreur = "Impossible d'enregistrer le fichier (vérifiez les droits du dossier uploads).";
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    // Suppression : basename() empêche de sortir du dossier uploads
    $nom = basename($_POST['supprimer']);
    if ($nom !== '.gitignore' && is_file(DOSSIER . $nom)) {
        unlink(DOSSIER . $nom);
        $_SESSION['flash'] = 'Fichier supprimé.';
    }
    header('Location: index.php');
    exit;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fichier plus gros que post_max_size : PHP vide $_POST et $_FILES
    $erreur = 'Le fichier est beaucoup trop volumineux.';
}

// Liste des fichiers, du plus récent au plus ancien
$fichiers = array_values(array_diff(scandir(DOSSIER), ['.', '..', '.gitignore']));
usort($fichiers, fn($a, $b) => filemtime(DOSSIER . $b) <=> filemtime(DOSSIER . $a));

$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Taille lisible : 1536 → « 1,5 Ko »
function taille(int $octets): string
{
    if ($octets >= 1024 * 1024) {
        return number_format($octets / 1024 / 1024, 1, ',', ' ') . ' Mo';
    }
    return number_format($octets / 1024, 1, ',', ' ') . ' Ko';
}

entete('TP 06 · Upload', 'Mes fichiers', 'Envoyez des images, des PDF ou des fichiers texte de 2 Mo maximum.');
?>

<?php if ($message): ?>
    <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($erreur): ?>
    <div class="alert alert-error"><?= e($erreur) ?></div>
<?php endif; ?>

<section class="card">
    <h2>Envoyer un fichier</h2>
    <form method="post" enctype="multipart/form-data" class="toolbar">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= TAILLE_MAX ?>">
        <input type="file" name="fichier" accept=".<?= implode(',.', array_keys($autorises)) ?>">
        <button class="btn">Envoyer</button>
    </form>
    <p class="hint">Formats acceptés : <?= implode(', ', array_keys($autorises)) ?> · 2 Mo maximum.</p>
</section>

<section class="card">
    <div class="card-head">
        <h2>Fichiers envoyés</h2>
        <span class="muted"><?= count($fichiers) ?> fichier(s)</span>
    </div>

    <?php if (!$fichiers): ?>
        <p class="muted">Aucun fichier pour l’instant.</p>
    <?php endif; ?>

    <div class="files">
        <?php foreach ($fichiers as $nom): ?>
            <?php
            $extension = pathinfo($nom, PATHINFO_EXTENSION);
            $nom_affiche = substr($nom, 9); // sans le préfixe aléatoire
            ?>
            <div class="file">
                <div class="file-preview">
                    <?php if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                        <img src="uploads/<?= rawurlencode($nom) ?>" alt="<?= e($nom_affiche) ?>">
                    <?php else: ?>
                        <?= strtoupper(e($extension)) ?>
                    <?php endif; ?>
                </div>
                <div class="file-body">
                    <span class="file-name"><?= e($nom_affiche) ?></span>
                    <span class="muted"><?= taille(filesize(DOSSIER . $nom)) ?> · <?= date('d/m/Y', filemtime(DOSSIER . $nom)) ?></span>
                    <div class="actions">
                        <a class="btn btn-light btn-sm" href="uploads/<?= rawurlencode($nom) ?>" download="<?= e($nom_affiche) ?>">Télécharger</a>
                        <form method="post" onsubmit="return confirm('Supprimer ce fichier ?');">
                            <input type="hidden" name="supprimer" value="<?= e($nom) ?>">
                            <button class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php pied(); ?>
