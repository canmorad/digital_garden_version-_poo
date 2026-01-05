<?php
session_start();

if (!isset($_SESSION["idUser"])) {
    header("location: ../public/login.php");
    exit;
}

require_once '../repository/UserRepository.php';
require_once '../config/Connection.php';

$userRepo = new UserRepository(Connection::getConnection());
$users = $userRepo->getAllUsers();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../public_assets/css/style_index.css">
    <link rel="stylesheet" href="../public_assets/css/style_dashboard_admine.css">
    <link rel="stylesheet" href="../public_assets/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Kranky&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Work+Sans:wght@410&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php include '../includes/header_index.php'; ?>

    <h2>Bienvenue Admin</h2>

    <div class="content-dashboard">
        <div class="container">

            <div class="topbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" placeholder="Rechercher un utilisateur">
                </div>

                <select class="filter">
                    <option value="all">Tous</option>
                    <option value="accepter">Acceptés</option>
                    <option value="bloque">Bloqués</option>
                </select>
            </div>

            <div class="users-grid">
                <!-- Exemple d'utilisateur -->
                <?php foreach ($users as $user): ?>
                    <?php if ($user['role'] === 'gardener'): ?>

                        <form method="post" action="../business_logic/Auth.php" class="user-card"
                            data-status="<?= $user['statut'] ?>">

                            <input type="hidden" name="idUser" value="<?= $user['id'] ?>">

                            <p class="user-name"><?= htmlspecialchars($user['nomcomplet']) ?></p>
                            <p class="user-email"><?= htmlspecialchars($user['nomutilisateur']) ?></p>

                            <div class="user-actions">

                                <!-- Bouton Accepter -->
                                <button type="submit" name="accepter" value="accepter"
                                    class="accepter <?= $user['statut'] === 'actif' ? 'disabled' : '' ?>"
                                    <?= $user['statut'] === 'actif' ? 'disabled' : '' ?>>
                                    Accepter
                                </button>

                                <!-- Bouton Bloquer -->
                                <button type="submit" name="bloquer" value="bloquer"
                                    class="bloquer <?= $user['statut'] === 'bloque' ? 'disabled' : '' ?>"
                                    <?= $user['statut'] === 'bloque' ? 'disabled' : '' ?>>
                                    Bloquer
                                </button>

                            </div>
                        </form>


                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="../public_assets/js/dashboard_admine.js"></script>
</body>

</html>