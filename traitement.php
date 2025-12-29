<?php
session_start();

// 1) Méthode HTTP
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// 2) CSRF
if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(400);
    exit('CSRF invalide.');
}

// 3) Honeypot (optionnel)
if (!empty($_POST['website'])) {
    http_response_code(400);
    exit('Requête suspecte.');
}

// 4) Récupération + validations
$nom     = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_SPECIAL_CHARS);
$email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

$erreurs = [];

if (!$nom) { $erreurs[] = "Le nom est obligatoire."; }
elseif (mb_strlen($nom) > 60) { $erreurs[] = "Le nom doit faire 60 caractères max."; }

if (!$email) { $erreurs[] = "L’email n’est pas valide."; }

if (!$message) { $erreurs[] = "Le message est obligatoire."; }
elseif (mb_strlen($message) < 10) { $erreurs[] = "Le message est trop court (min. 10)."; }
elseif (mb_strlen($message) > 1000) { $erreurs[] = "Le message est trop long (max. 1000)."; }

// 5) Upload
if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
    $erreurs[] = "Le fichier est obligatoire.";
} else {
    $tailleMax = 2 * 1024 * 1024;
    $extensions = ['jpg','jpeg','png','pdf'];

    $name = $_FILES['fichier']['name'];
    $tmp  = $_FILES['fichier']['tmp_name'];
    $size = $_FILES['fichier']['size'];
    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if ($size > $tailleMax) { $erreurs[] = "Fichier trop volumineux (max 2 Mo)."; }
    if (!in_array($ext, $extensions, true)) { $erreurs[] = "Extension non autorisée (jpg, jpeg, png, pdf)."; }
}

// 6) Erreurs → stockage flash
if ($erreurs) {
    $_SESSION['flash'] = [
        'errors' => $erreurs,
        'old'    => ['nom'=>$nom,'email'=>$email,'message'=>$message]
    ];
    header('Location: contact.php', true, 303);
    exit;
}

// 7) Déplacement du fichier
$destDir = __DIR__ . '/uploads';
if (!is_dir($destDir)) { mkdir($destDir, 0775, true); }

$final = uniqid('file_', true) . '.' . $ext;
if (!move_uploaded_file($tmp, $destDir . '/' . $final)) {
    $_SESSION['flash'] = ['errors' => ["Échec lors de l’enregistrement du fichier."], 'old' => ['nom'=>$nom,'email'=>$email,'message'=>$message]];
    header('Location: contact.php', true, 303);
    exit;
}

// 8) Sauvegarde JSON
$dataFile = __DIR__ . '/messages.json';
if (!file_exists($dataFile)) { file_put_contents($dataFile, json_encode([])); }

$ancienneData = json_decode(file_get_contents($dataFile), true);
if (!is_array($ancienneData)) $ancienneData = [];

$ancienneData[] = [
    'nom' => $nom,
    'email' => $email,
    'message' => $message,
    'fichier' => $final,
    'date' => date('Y-m-d H:i:s')
];

file_put_contents($dataFile, json_encode($ancienneData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// 9) Succès → flash 
$_SESSION['flash'] = [
    'success' => "Merci $nom, votre message a été reçu avec succés. Pièce jointe : $final"
];
header('Location: contact.php', true, 303);
exit;
