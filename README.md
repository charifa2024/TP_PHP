# Travaux pratiques PHP & MySQL

Réponses aux six TP du module « Développement web dynamique ».
Chaque TP se trouve dans sa propre branche :

| Branche | TP | Dossier |
| --- | --- | --- |
| `tp01-crud` | TP 01 — CRUD (gestion de contacts) | `tp01-crud/` |
| `tp02-captcha` | TP 02 — CAPTCHA | `tp02-captcha/` |
| `tp03-chat` | TP 03 — Chat | `tp03-chat/` |
| `tp04-formulaire` | TP 04 — Formulaire d'inscription | `tp04-formulaire/` |
| `tp05-session` | TP 05 — Session (espace membre) | `tp05-session/` |
| `tp06-upload` | TP 06 — Upload de fichiers | `tp06-upload/` |

La branche `main` contient la partie commune : la mise en page (`layout.php`),
le style (`style.css`), la connexion à la base (`config.php`) et la page d'accueil.

## Lancer un TP

1. Copier le projet dans `htdocs` (XAMPP) puis démarrer Apache et MySQL.
2. Se placer sur la branche du TP, par exemple :

   ```bash
   git checkout tp01-crud
   ```

3. Pour les TP 01, 03 et 05, importer le fichier `database.sql` du dossier du TP
   dans phpMyAdmin. Il crée la base `tp_php` et la table du TP.
4. Ouvrir `http://localhost/TP-PHP-MySQL/` dans le navigateur.

La connexion utilise le compte XAMPP par défaut (`root` sans mot de passe).
Pour changer ces valeurs, modifier `config.php`.

Pour le TP 06 sous Linux, le dossier `tp06-upload/uploads` doit être accessible
en écriture par Apache :

```bash
chmod 777 tp06-upload/uploads
```

## Sécurité

- Requêtes préparées PDO contre les injections SQL.
- `htmlspecialchars()` (fonction `e()`) sur tout ce qui est affiché, contre les failles XSS.
- Mots de passe hachés avec `password_hash()` et vérifiés avec `password_verify()`.
