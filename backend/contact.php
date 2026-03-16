<?php
/* ============================================================
   backend/contact.php
   Rôle : sauvegarder les messages du formulaire contact
   ============================================================ */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['succes' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$prenom  = trim($_POST['prenom']  ?? '');
$nom     = trim($_POST['nom']     ?? '');
$email   = trim($_POST['email']   ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
if (empty($prenom) || empty($nom) || empty($email) || empty($message)) {
    echo json_encode(['succes' => false, 'message' => 'Veuillez remplir tous les champs.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['succes' => false, 'message' => 'Adresse email invalide.']);
    exit;
}

// Sauvegarde en BDD
try {
    $db = getDB();
    $db->prepare('
        INSERT INTO messages_contact (prenom, nom, email, message)
        VALUES (?, ?, ?, ?)
    ')->execute([$prenom, $nom, $email, $message]);

    echo json_encode(['succes' => true, 'message' => 'Message envoyé avec succès !']);
} catch (PDOException $e) {
    echo json_encode(['succes' => false, 'message' => 'Erreur lors de la sauvegarde.']);
}
