<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se connecter</title>
    <link rel="stylesheet" href="../public_assets/css/style_index.css">
    <link rel="stylesheet" href="../public_assets/css/style_login.css">
    <link rel="stylesheet" href="../public_assets/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Kranky&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Work+Sans:wght@410&display=swap"
        rel="stylesheet">

</head>

<body>

    <?php include '../includes/header_index.php'; ?>

    <section class="section-form ">
        <div class="login-box">

            <form class="form-login" method="GET" action="login.php">
                <h2>Se connecter</h2>

                <div class="input-box username">
                    <span class="icon">
                        <i class="fa-regular fa-circle-user"></i>
                    </span>
                    <label for="username">Nom d'utilisateur
                        <span style="color: red;"></label>
                    <input type="text" id="username" name="username"
                        value="<?= !empty($values[0]) ? $values[0] : '' ?>">


                </div>

                <div class="input-box password">
                    <span class="icon">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <label for="password" name="password">Mot de passe <span></span></label>
                    <input type="password" id="password" name="password"
                        value="<?= !empty($values[1]) ? $values[1] : '' ?>">


                </div>

                <button class="register" type="submit">Se connecter</button>

                <div class="register-link">
                    <p>
                        Vous n'avez pas de compte ?
                        <a href="register.php">S'inscrire</a>
                    </p>
                </div>
            </form>
        </div>

    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../public_assets/js/validation_form.js"></script>
</body>

</html>