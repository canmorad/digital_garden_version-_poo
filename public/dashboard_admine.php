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
                <div class="user-card" data-status="pending" id-user="1">
                    <p class="user-name">Morad Benaissa</p>
                    <p class="user-email">morad@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>

                <div class="user-card" data-status="accepter" id-user="2">
                    <p class="user-name">Said Aabilla</p>
                    <p class="user-email">said@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>

                <div class="user-card" data-status="pending" id-user="1">
                    <p class="user-name">Morad Benaissa</p>
                    <p class="user-email">morad@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>

                <div class="user-card" data-status="accepter" id-user="2">
                    <p class="user-name">Said Aabilla</p>
                    <p class="user-email">said@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>

                <div class="user-card" data-status="pending" id-user="1">
                    <p class="user-name">Morad Benaissa</p>
                    <p class="user-email">morad@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>

                <div class="user-card" data-status="accepter" id-user="2">
                    <p class="user-name">Said Aabilla</p>
                    <p class="user-email">said@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>

                <div class="user-card" data-status="bloque" id-user="3">
                    <p class="user-name">Sara Elmar</p>
                    <p class="user-email">sara@example.com</p>
                    <div class="user-actions">
                        <button class="accepter">Accepter</button>
                        <button class="bloquer">Bloquer</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="../public_assets/js/dashboard_admine.js"></script>
</body>
</html>
