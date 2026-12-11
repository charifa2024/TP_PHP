<?php
// Affiche les derniers messages du salon.
// Inclus par index.php au chargement, puis appelé toutes les 3 secondes par le JavaScript.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config.php';
require_once '../layout.php';

const NB_MESSAGES = 20; // nombre de messages affichés

// On prend les 20 plus récents, puis on les remet dans l'ordre chronologique
$messages = db()->query(
    'SELECT * FROM (SELECT * FROM messages ORDER BY id DESC LIMIT ' . NB_MESSAGES . ') AS derniers ORDER BY id'
)->fetchAll();

$moi = $_SESSION['pseudo'] ?? null;
?>
<?php foreach ($messages as $m): ?>
    <div class="msg<?= $m['pseudo'] === $moi ? ' moi' : '' ?>">
        <div class="msg-meta"><strong><?= e($m['pseudo']) ?></strong> · <?= date('d/m à H:i', strtotime($m['envoye_le'])) ?></div>
        <?= e($m['contenu']) ?>
    </div>
<?php endforeach; ?>
<?php if (!$messages): ?>
    <p class="muted">Aucun message pour l’instant. Lancez la discussion !</p>
<?php endif; ?>
