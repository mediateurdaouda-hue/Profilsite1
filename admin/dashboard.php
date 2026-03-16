<?php
require_once __DIR__ . '/../backend/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

$db = getDB();
$h  = fn($s) => htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');

// Action : marquer message comme lu
if (isset($_GET['lu'])) {
    $db->prepare('UPDATE messages_contact SET lu = 1 WHERE id = ?')->execute([(int)$_GET['lu']]);
    header('Location: ' . APP_URL . '/admin/dashboard.php');
    exit;
}

// Action : supprimer message
if (isset($_GET['supprimer'])) {
    $db->prepare('DELETE FROM messages_contact WHERE id = ?')->execute([(int)$_GET['supprimer']]);
    header('Location: ' . APP_URL . '/admin/dashboard.php');
    exit;
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

// Statistiques
$nbUsers    = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$nbMessages = $db->query('SELECT COUNT(*) FROM messages_contact')->fetchColumn();
$nbNonLus   = $db->query('SELECT COUNT(*) FROM messages_contact WHERE lu = 0')->fetchColumn();
$nbProjets  = $db->query('SELECT COUNT(*) FROM projects')->fetchColumn();

// Messages
$messages = $db->query('SELECT * FROM messages_contact ORDER BY created_at DESC')->fetchAll();

// Utilisateurs
$users = $db->query('SELECT u.id, u.username, u.email, u.created_at, p.nom_complet, p.titre FROM users u LEFT JOIN profiles p ON p.user_id = u.id ORDER BY u.created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Administration — ProfilSite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
    <link rel="stylesheet" href="css/admin.css"/>
</head>
<body>

<!-- Navbar admin -->
<nav class="admin-nav">
    <a href="<?= APP_URL ?>/admin/dashboard.php" class="brand">
        Profil<span>Site</span> <small style="font-size:.7rem; opacity:.7;">Admin</small>
    </a>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white small"><i class="bi bi-person-circle me-1"></i><?= $h($_SESSION['admin_name']) ?></span>
        <a href="?logout=1" class="btn btn-sm btn-outline-light">
            <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
        </a>
    </div>
</nav>

<div class="container-fluid px-4 py-4">

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-num"><?= $nbUsers ?></div>
                <div class="stat-label"><i class="bi bi-people me-1"></i>Utilisateurs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="border-left-color:#6366f1;">
                <div class="stat-num"><?= $nbMessages ?></div>
                <div class="stat-label"><i class="bi bi-envelope me-1"></i>Messages</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="border-left-color:#ef4444;">
                <div class="stat-num"><?= $nbNonLus ?></div>
                <div class="stat-label"><i class="bi bi-envelope-exclamation me-1"></i>Non lus</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="border-left-color:#22c55e;">
                <div class="stat-num"><?= $nbProjets ?></div>
                <div class="stat-label"><i class="bi bi-folder2 me-1"></i>Projets</div>
            </div>
        </div>
    </div>

    <!-- Onglets -->
    <div class="d-flex gap-2 mb-4">
        <div class="tab-btn active" onclick="showTab('messages', this)">
            <i class="bi bi-envelope me-1"></i>Messages
            <?php if ($nbNonLus > 0): ?>
                <span class="badge-nonlu ms-1"><?= $nbNonLus ?></span>
            <?php endif; ?>
        </div>
        <div class="tab-btn" onclick="showTab('utilisateurs', this)">
            <i class="bi bi-people me-1"></i>Utilisateurs
        </div>
    </div>

    <!-- TAB MESSAGES -->
    <div id="tab-messages">
        <div class="section-title">
            <i class="bi bi-envelope-fill me-2 text-warning"></i>Messages reçus
        </div>

        <?php if (empty($messages)): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                Aucun message pour le moment.
            </div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="msg-card <?= $msg['lu'] ? '' : 'non-lu' ?>">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                        <div>
                            <?php if (!$msg['lu']): ?>
                                <span class="badge-nonlu me-2">Nouveau</span>
                            <?php endif; ?>
                            <strong><?= $h($msg['prenom']) ?> <?= $h($msg['nom']) ?></strong>
                            <span class="text-muted small ms-2"><?= $h($msg['email']) ?></span>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></small>
                            <?php if (!$msg['lu']): ?>
                                <a href="?lu=<?= $msg['id'] ?>" class="btn btn-sm btn-outline-success" title="Marquer comme lu">
                                    <i class="bi bi-check2"></i>
                                </a>
                            <?php endif; ?>
                            <a href="?supprimer=<?= $msg['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer ce message ?')"
                               title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                    <p class="mt-2 mb-0" style="color:#334155; line-height:1.7;">
                        <?= nl2br($h($msg['message'])) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- TAB UTILISATEURS -->
    <div id="tab-utilisateurs" class="d-none">
        <div class="section-title">
            <i class="bi bi-people-fill me-2 text-primary"></i>Utilisateurs inscrits
        </div>

        <div class="bg-white rounded-3 shadow-sm overflow-hidden">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="small text-muted fw-semibold py-3 ps-3">#</th>
                        <th class="small text-muted fw-semibold py-3">Utilisateur</th>
                        <th class="small text-muted fw-semibold py-3">Email</th>
                        <th class="small text-muted fw-semibold py-3">Nom complet</th>
                        <th class="small text-muted fw-semibold py-3">Métier</th>
                        <th class="small text-muted fw-semibold py-3">Inscription</th>
                        <th class="small text-muted fw-semibold py-3">Mini-site</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="ps-3 text-muted small"><?= $u['id'] ?></td>
                            <td class="fw-semibold">@<?= $h($u['username']) ?></td>
                            <td class="text-muted small"><?= $h($u['email']) ?></td>
                            <td><?= $h($u['nom_complet'] ?: '—') ?></td>
                            <td class="text-muted small"><?= $h($u['titre'] ?: '—') ?></td>
                            <td class="text-muted small"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <a href="<?= APP_URL ?>/profil.php?u=<?= urlencode($u['username']) ?>"
                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showTab(tab, btn) {
    document.getElementById('tab-messages').classList.add('d-none');
    document.getElementById('tab-utilisateurs').classList.add('d-none');
    document.getElementById('tab-' + tab).classList.remove('d-none');
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}
</script>
</body>
</html>
