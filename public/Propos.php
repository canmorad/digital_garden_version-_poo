<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>À propos de nous</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../public_assets/css/style_index.css">
    <link rel="stylesheet" href="../public_assets/css/style_propos.css">
    <link rel="stylesheet" href="../public_assets/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kranky&family=Work+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include '../includes/header_index.php'; ?>

<main class="apropos">

    <section class="apropos-hero">
        <h1>À propos de nous</h1>
        <p>Organisez vos idées, gérez vos notes et boostez votre productivité.</p>
    </section>

    <section class="apropos-content">
        <div class="card">
            <i class="fa-solid fa-lightbulb"></i>
            <h3>Notre mission</h3>
            <p>
                Offrir une plateforme simple et efficace pour créer, organiser
                et retrouver facilement vos notes au quotidien.
            </p>
        </div>

        <div class="card">
            <i class="fa-solid fa-users"></i>
            <h3>Notre vision</h3>
            <p>
                Aider chaque utilisateur à mieux structurer ses idées
                personnelles, professionnelles et académiques.
            </p>
        </div>

        <div class="card">
            <i class="fa-solid fa-lock"></i>
            <h3>Sécurité & fiabilité</h3>
            <p>
                Vos données sont protégées et accessibles uniquement par vous,
                avec une expérience fluide et sécurisée.
            </p>
        </div>
    </section>

</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
