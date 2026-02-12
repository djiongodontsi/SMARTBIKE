<ul class="nav-list">

    <li class="nav-item">
        <a href="velos.php"
            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'velos.php' ? 'active' : ''; ?>">
            <i class="fas fa-bicycle"></i> Vélos
        </a>
    </li>
    <li class="nav-item">
        <a href="contact.php"
            class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> Contact
        </a>
    </li>
    <li class="nav-item">
        <a href="accueil.php" class="nav-link btn-logout">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </li>

</ul>