<?php
require_once __DIR__ . '/../backend/config.php';


if (isset($_SESSION['admin_id'])) {
    header('Location: ' . APP_URL . '/admin/dashboard.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header('Location: ' . APP_URL . '/admin/dashboard.php');
            exit;
        } else {
            $erreur = 'Identifiants incorrects.';
        }
    }
}

$h = fn($s) => htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin — ProfilSite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
    <link rel="stylesheet" href="css/admin.css"/>
</head>
<body class="admin-login-body">
<div class="admin-card">
    <div class="text-center mb-4">
        <div class="admin-logo">Profil<span>Site</span></div>
        <p class="text-muted small mt-1">Espace Administrateur 🔐</p>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-danger py-2 small"><?= $h($erreur) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-semibold">Nom d'utilisateur</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control" placeholder="admin" required/>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required/>
            </div>
        </div>
        <button type="submit" class="btn-admin">
            <i class="bi bi-shield-lock me-2"></i>Connexion Admin
        </button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
