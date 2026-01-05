<header>
    <div class="container">
        <div class="logo">
            <h1>
                <span class="digital">Digital</span>
                <span class="garden">Garden</span>
            </h1>
        </div>

        <nav>
            <span class="icon-menu">
                <i class="fa-solid fa-bars"></i>
            </span>

            <span class="move-menu">
                <i class="fa-solid fa-x"></i>
            </span>

            <ul class="menu">
                <li><a href="register.php">S'inscrire</a></li>
                <li><a href="login.php">Se connecter</a></li>
                <li><a href="propos.php">À propos de nous</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
    const iconMenu = document.querySelector('.icon-menu');
    const moveMenu = document.querySelector('.move-menu');
    const menu = document.querySelector('.menu');

    iconMenu.addEventListener('click', () => {
        menu.classList.add('open');
        moveMenu.classList.add('show');
    });

    moveMenu.addEventListener('click', () => {
        menu.classList.remove('open');
        moveMenu.classList.remove('show');
    });

</script>