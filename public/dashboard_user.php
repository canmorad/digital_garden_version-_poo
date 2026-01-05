<?php
session_start();
if (!isset($_SESSION["idUser"])) {
    header("location: ../public/login.php");
}

require_once '../repository/ThemeRepository.php';
require_once '../repository/NoteRepository.php';
require_once '../config/Connection.php';
$themeRepo = new ThemeRepository(Connection::getConnection());
$notesRepo = new NoteRepository(Connection::getConnection());
$themes = $themeRepo->getAllThemes($_SESSION["idUser"]);
$notes = $notesRepo->getAllNotes($_SESSION["idUser"]);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="../public_assets/css/style_index.css">
    <link rel="stylesheet" href="../public_assets/css/style_dashboard_user.css">
    <link rel="stylesheet" href="../public_assets/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Kranky&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Work+Sans:wght@410&display=swap"
        rel="stylesheet">
</head>

<body>

    <?php include '../includes/header_index.php'; ?>

    <h2>
        Bienvenue
        <span class="username"><?= $_SESSION["nom"] ?></span>
    </h2>

    <div class="content-dashboard">
        <div class="container">

            <div class="topbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" placeholder="Rechercher une note">
                </div>

                <div class="custom-dropdown">
                    <div class="dropdown-selected">
                        <span class="icon"><ion-icon name="bookmark-outline"></ion-icon></span>
                        <span class="text">Theme</span>
                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                    </div>
                </div>

                <div class="dropdown-modal">
                    <div class="dropdown-box">
                        <div class="dropdown-options">
                            <div class="dropdown-option" data-value="theme">
                                <span class="icon"><i class="fa-solid fa-bookmark"></i></span>
                                <span class="text">Theme</span>
                            </div>
                            <div class="dropdown-option" data-value="importance">
                                <span class="icon"><i class="fa-solid fa-star"></i></span>
                                <span class="text">Importance</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="notes-grid">

                <?php foreach ($notes as $note): ?>
                    <div class="note-card" id-note="<?= $note["id"] ?>" contenu="<?= $note["contenu"] ?>"
                        importance="<?= $note["importance"] ?>" idTheme="<?= $note["idTheme"] ?>"
                        nomTheme="<?= $note['idTheme'] != 0 ? $note["titreTheme"] : 'Sans catégorie' ?>">
                        <p class="note-title"><?=$note['titre']?></p>
                        <p class="note-temp"><?=$note['contenu']?></p>
                    </div>
                <?php endforeach ?>

            </div>

            <div class="add-note-btn">
                <i class="fa-solid fa-plus"></i>
            </div>

        </div>
    </div>

    <!-- Ajouter Note -->
    <section class="add-note-section" <?= isset($_SESSION['openModalAddNote']) ? 'style="display: block"' : '' ?>>
        <div class="add-note-container">

            <form method="POST" action="../business_logic/Auth.php">
                <input type="hidden" name="idNote" value="" class="idNote">
                <header class="add-note-header">
                    <button type="submit" name="closeNote" class="close-note"><i
                            class="fa-solid fa-arrow-left"></i></button>
                    <h3>Nouvelle note</h3>
                    <button type="submit" name="deleteNote"  class="delete-note"><i class="fa-solid fa-trash"></i></button>
                </header>

                <div class="add-note-body">
                    <input type="text" name="titre" class="note-title-input" placeholder="Titre">
                    <div class="note-options">
                        <div class="option category-btn">
                            <i class="fa-solid fa-bookmark"></i>
                            <input type="hidden" name="categorie-value" class="categorie-value" value="0">
                            <span class="nom-categorie">Sans catégorie</span>
                            <i class="fa-solid fa-chevron-down"></i>

                            <div class="categorie-all">

                                <div class="categorie-item active" data-theme="0">
                                    <span class="icon">
                                        <i class="fa-solid fa-bookmark"></i>
                                    </span>
                                    <div class="info">
                                        <p class="name">Sans catégorie</p>
                                        <small class="desc">Notes sans thème</small>
                                    </div>
                                </div>

                                <?php foreach ($themes as $theme): ?>
                                    <div class="categorie-item" data-theme="<?= $theme['id'] ?>">
                                        <span class="icon" style="color:<?= $theme['couleur'] ?>">
                                            <i class="fa-solid fa-bookmark"></i>
                                        </span>
                                        <div class="info">
                                            <p class="name"><?= $theme['titre'] ?></p>
                                            <small class="desc"><?= $theme['description'] ?></small>
                                        </div>
                                    </div>
                                <?php endforeach ?>

                                <button class="ajouter-theme">
                                    <ion-icon name="add-circle-outline"></ion-icon>
                                    <span>Nouvelle catégorie</span>
                                </button>

                            </div>

                        </div>

                        <span style="color: red">
                            <?= isset($_SESSION['errorNote']) ? $_SESSION['errorNote'] : '' ?>
                        </span>

                        <div class="option importance-btn">
                            <i class="fa-solid fa-star"></i>
                            <input type="hidden" name="importance-value" class="importance-value" value="0">
                            <span class="nombre-etoile">Importance</span>
                            <i class="fa-solid fa-chevron-down"></i>

                            <!-- Modale Importance -->
                            <div class="modale-etoile">
                                <span data-importance="0">
                                    <p>Sans importance</p>
                                </span>
                                <span data-importance="1">
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <span data-importance="2">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <span data-importance="3">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <span data-importance="4">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <span data-importance="5">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </span>
                            </div>
                        </div>

                    </div>

                    <textarea name="contenu" class="note-content" placeholder="Écrire la note..."></textarea>
                </div>

                <button type="submit" name="note" value="addNote" class="save-note-btn">
                    <i class="fa-solid fa-check"></i>
                </button>
            </form>

        </div>

        <!-- Ajouter Theme -->
        <div class="theme-modal" <?= isset($_SESSION['openModalAddTheme']) ? 'style="display: flex"' : '' ?>>
            <div class="theme-box">
                <h4>Nouvelle catégorie</h4>
                <form method="POST" action="../business_logic/Auth.php">
                    <div class="field">
                        <label>Nom de la catégorie
                            <span style="color: red">
                                <?= isset($_SESSION['errorTheme']) ? $_SESSION['errorTheme'] : '' ?>
                            </span>
                        </label>
                        <input type="text" name="titre" placeholder="Ex : Travail, Études">
                    </div>

                    <div class="field">
                        <label>Description</label>
                        <textarea name="description" placeholder="Description de la catégorie..."></textarea>
                    </div>

                    <div class="field">
                        <label>Couleur</label>
                        <input type="color" name="couleur" value="#D10404">
                    </div>

                    <div class="theme-actions">
                        <button type="submit" name="cancelTheme" class="cancel-theme">Annuler</button>
                        <button type="submit" name="theme" class="save-theme">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php unset($_SESSION['openModalAddNote']); ?>
    <?php include '../includes/footer.php'; ?>
    <script src="../public_assets/js/dashboard_user.js"></script>
</body>

</html>