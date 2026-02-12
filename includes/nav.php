<ul class="nav-list">
    <li class="nav-item">
        <a href="accueil.php"
            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'a ccueil.php' ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> Accueil
        </a>
    </li>

    <li class="nav-item">
        <a href="connection.php" class="nav-link">
            <i class="fas fa-user"></i> Connexion
        </a>
    </li>

    <a href="inscription.php" class="nav-link btn-logout">
        <i class="fas fa-sign-out-alt"></i>inscription
    </a>
    </li>


</ul>