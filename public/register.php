<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire</title>
    <link rel="stylesheet" href="../public_assets/css/style_index.css">
    <link rel="stylesheet" href="../public_assets/css/style_register.css">
    <link rel="stylesheet" href="../public_assets/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Kranky&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Work+Sans:wght@410&display=swap"
        rel="stylesheet">

</head>

<body>

    <<?php include '../includes/header_index.php'; ?>

        <section class="section-form">
            <div class="register-box">
                <form class="form-register" method="POST" action="../business_logic/Auth.php">
                    <h2>S'inscrire</h2>

                    <div class="input-box fullname">
                        <span class="icon">
                            <i class="fa-regular fa-circle-user"></i>
                        </span>
                        <label for="fullname">Nom complet <span></span></label>
                        <input type="text" id="fullname" name="fullname"
                            value="<?= isset($_SESSION["nomComplet"]) ? $_SESSION["nomComplet"] : '' ?>">


                    </div>
                    <div class="input-box username">
                        <span class="icon">
                            <i class="fa-regular fa-circle-user"></i>
                        </span>
                        <label for="username">Nom d'utilisateur
                            <span
                                style="color: red;"><?= isset($_SESSION["errorMessage"]) ? $_SESSION["errorMessage"] : '' ?></span></label>
                        <input type="text" id="username" name="username"
                            value="<?= isset($_SESSION["username"]) ? $_SESSION["username"] : '' ?>">
                    </div>

                    <div class="input-box password">
                        <span class="icon">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <label for="password" name="password">Mot de passe <span></span></label>
                        <input type="password" id="password" name="password"
                            value="<?= isset($_SESSION["password"]) ? $_SESSION["password"] : '' ?>">

                    </div>

                    <div class="input-box confirm-password">
                        <span class="icon">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <label for="password">Confirmer <span></span></label>
                        <input type="password" id="confirm-password" name="confirm-password"
                            value="<?= isset($_SESSION["password"]) ? $_SESSION["password"] : '' ?>">


                    </div>

                    <button type="submit" name="register" value="register" class="register">S'inscrire</button>
                    <div class="register-link">
                        <p>
                            Vous avez déjà un compte ?
                            <a href="login.php">Se connecter</a>
                        </p>
                    </div>
                </form>
            </div>

        </section>

        <?php include '../includes/footer.php'; ?>
        <!-- <script src="../public_assets/js/validation_form.js"></script> -->
</body>

</html>