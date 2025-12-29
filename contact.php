<?php
session_start();

// Génération du token CSRF si inexistant
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Récupération des messages flash
$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="cv.css" rel="stylesheet">
    <link href="boss.css" rel="stylesheet">
    <script src="script.js" defer></script>
    <title>Contact</title>
</head>
<body>
<header>
    <h1>CONTACT</h1>
    <nav class="site-navigation">
        <ul class="site-menu">
            <li><a href="indesx3.html" class="nav-link"><strong>Home</strong></a></li>
            <li><a href="cv.html" class="nav-link"><strong>Mon CV</strong></a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
        </ul>
    </nav>
</header>

<?php if(!empty($flash['errors'])): ?>
    <div class="flash errors">
        <?php foreach($flash['errors'] as $error) echo "<p>$error</p>"; ?>
    </div>
<?php endif; ?>

<?php if(!empty($flash['success'])): ?>
    <div class="flash success">
        <p><?php echo $flash['success']; ?></p>
    </div>
<?php endif; ?>

<form id="contactForm" action="traitement.php" method="post" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

    <div class="field">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" type="text" required value="<?php echo htmlspecialchars($flash['old']['nom'] ?? ''); ?>">
        <div class="message" aria-live="polite"></div>
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?php echo htmlspecialchars($flash['old']['email'] ?? ''); ?>">
        <div id="emailHelp" class="message" aria-live="polite"></div>
    </div>

    <div class="field">
        <label for="message">Message :</label><br>
        <textarea id="message" name="message" rows="4" cols="30" required><?php echo htmlspecialchars($flash['old']['message'] ?? ''); ?></textarea>
    </div>

    <div class="field">
        <label for="fichier">Pièce jointe (JPG/PNG/PDF, 2 Mo max) — <strong>obligatoire</strong></label>
        <input id="fichier" name="fichier" type="file" required>
        <div class="message" aria-live="polite"></div>
    </div>

    <div class="tnt">
        <button type="submit"><h2>Envoyer</h2></button>
        <div id="result" aria-live="polite"></div>
    </div>
</form>

<footer>
    <p>© <span id="annee"></span> NJOYA-Sorbonne-Paris-Nord</p>
    <p>By FIFEN MATHIEU — BUT Informatique.univ-Villetaneuse</p>
    <h3>Horloge en direct</h3>
    <p id="horloge">--:--:--</p>
</footer>
</body>
</html>
