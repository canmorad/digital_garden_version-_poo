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

    <h2>Bienvenue</h2>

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
                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>

                <div class="note-card">
                    <p class="note-title">Titre de la note</p>
                    <p class="note-temp">Contenu rapide ou description...</p>
                </div>
                <!-- répéter note-card selon besoin -->
            </div>

            <div class="add-note-btn">
                <i class="fa-solid fa-plus"></i>
            </div>

        </div>
    </div>

    <!-- Ajouter Note -->
    <section class="add-note-section">
        <div class="add-note-container">

            <header class="add-note-header">
                <button class="close-note"><i class="fa-solid fa-arrow-left"></i></button>
                <h3>Nouvelle note</h3>
                <button class="delete-note"><i class="fa-solid fa-trash"></i></button>
            </header>

            <div class="add-note-body">
                <input type="text" class="note-title-input" placeholder="Titre">

                <div class="note-options">
                    <div class="option category-btn">
                        <i class="fa-solid fa-bookmark"></i>
                        <span>Sans catégorie</span>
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

                            <div class="categorie-item" data-theme="1">
                                <span class="icon" style="color:#D10404">
                                    <ion-icon name="bookmark"></ion-icon>
                                </span>
                                <div class="info">
                                    <p class="name">Travail</p>
                                    <small class="desc">Notes professionnelles</small>
                                </div>
                            </div>

                            <div class="categorie-item" data-theme="2">
                                <span class="icon" style="color:#1E88E5">
                                    <ion-icon name="bookmark"></ion-icon>
                                </span>
                                <div class="info">
                                    <p class="name">Personnel</p>
                                    <small class="desc">Notes personnelles</small>
                                </div>
                            </div>

                            <div class="categorie-item" data-theme="3">
                                <span class="icon" style="color:#43A047">
                                    <ion-icon name="bookmark"></ion-icon>
                                </span>
                                <div class="info">
                                    <p class="name">Études</p>
                                    <small class="desc">Cours et révisions</small>
                                </div>
                            </div>

                            <button class="ajouter-theme">
                                <ion-icon name="add-circle-outline"></ion-icon>
                                <span>Nouvelle catégorie</span>
                            </button>

                        </div>

                    </div>

                    <div class="option importance-btn">
                        <i class="fa-solid fa-star"></i>
                        <span>Importance</span>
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

                <textarea class="note-content" placeholder="Écrire la note..."></textarea>
            </div>

            <button class="save-note-btn">
                <i class="fa-solid fa-check"></i>
            </button>
        </div>

        <!-- Ajouter Theme -->
        <div class="theme-modal">
            <div class="theme-box">
                <h4>Nouvelle catégorie</h4>

                <div class="field">
                    <label>Nom de la catégorie</label>
                    <input type="text" placeholder="Ex : Travail, Études">
                </div>

                <div class="field">
                    <label>Description</label>
                    <textarea placeholder="Description de la catégorie..."></textarea>
                </div>

                <div class="field">
                    <label>Couleur</label>
                    <input type="color" value="#D10404">
                </div>

                <div class="theme-actions">
                    <button class="cancel-theme">Annuler</button>
                    <button class="save-theme">Enregistrer</button>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../public_assets/js/dashboard_user.js"></script>
</body>

</html>