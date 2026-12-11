<?php
session_start();
require_once '../config.php';
require_once '../layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Choix du pseudo (gardé en session)
    if (isset($_POST['pseudo'])) {
        $pseudo = trim($_POST['pseudo']);
        if ($pseudo !== '' && mb_strlen($pseudo) <= 30) {
            $_SESSION['pseudo'] = $pseudo;
        }
    }

    // 2) Changer de pseudo
    if (isset($_POST['quitter'])) {
        unset($_SESSION['pseudo']);
    }

    // 3) Envoi d'un message (l'heure est ajoutée par MySQL)
    if (isset($_POST['contenu'], $_SESSION['pseudo'])) {
        $contenu = trim($_POST['contenu']);
        if ($contenu !== '') {
            $requete = db()->prepare('INSERT INTO messages (pseudo, contenu) VALUES (?, ?)');
            $requete->execute([$_SESSION['pseudo'], mb_substr($contenu, 0, 500)]);
        }
    }

    // Redirection pour éviter un double envoi si on actualise la page
    header('Location: index.php');
    exit;
}

$pseudo = $_SESSION['pseudo'] ?? null;

entete('TP 03 · Chat', 'Salon de discussion', 'Choisissez un pseudo et discutez en direct. Le fil s’actualise toutes les 3 secondes.');
?>

<?php if (!$pseudo): ?>
    <section class="card narrow">
        <h2>Choisissez un pseudo</h2>
        <form method="post" class="chat-form">
            <input type="text" name="pseudo" maxlength="30" placeholder="Votre pseudo" required autofocus>
            <button class="btn">Entrer</button>
        </form>
    </section>
<?php endif; ?>

<section class="card">
    <div class="card-head">
        <h2>Salon</h2>
        <div class="actions">
            <?php if ($pseudo): ?>
                <span class="pill"><span class="dot"></span><?= e($pseudo) ?></span>
                <form method="post">
                    <button class="btn btn-light btn-sm" name="quitter" value="1">Changer de pseudo</button>
                </form>
            <?php endif; ?>
            <button class="btn btn-light btn-sm" type="button" onclick="actualiser()">↻ Actualiser</button>
        </div>
    </div>

    <div class="chat-box" id="messages">
        <?php include 'messages.php'; ?>
    </div>

    <?php if ($pseudo): ?>
        <form method="post" class="chat-form">
            <input type="text" name="contenu" maxlength="500" placeholder="Écrire un message…" required autofocus autocomplete="off">
            <button class="btn">Envoyer</button>
        </form>
    <?php endif; ?>
</section>

<script>
    const boite = document.getElementById('messages');
    boite.scrollTop = boite.scrollHeight;

    // Recharge la liste des messages sans recharger la page
    function actualiser() {
        fetch('messages.php')
            .then(reponse => reponse.text())
            .then(html => {
                const enBas = boite.scrollHeight - boite.scrollTop - boite.clientHeight < 50;
                boite.innerHTML = html;
                if (enBas) {
                    boite.scrollTop = boite.scrollHeight;
                }
            });
    }

    setInterval(actualiser, 3000);
</script>

<?php pied(); ?>
