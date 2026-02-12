<?php
// Inclure l'initialisation
require_once 'config/init.php';

// Récupérer le dernier vélo ajouté
try {
    $conn = getConnection();
    $sql = "SELECT * FROM velos v LEFT JOIN categories c ON v.id_categorie = c.id_categorie ORDER BY v.id_velo DESC LIMIT 1;";

    $dernier_velo = $conn->query($sql)->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $dernier_velo = null;
    $error = "Erreur lors de la récupération des données : " . $e->getMessage();
}
?>

<?php include 'includes/header_utilisateur.php'; ?>

<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Bienvenue chez SmartBike</h1>
            <p class="hero-subtitle">Découvrez nos vélos électriques innovants pour un futur plus vert</p>
            <a href="velos.php" class="btn btn-primary">Découvrir nos vélos</a>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="section-title">Notre dernière nouveauté</h2>

        <?php if ($dernier_velo): ?>
            <div class="latest-bike">
                <div class="latest-bike-image"> <img src="images<?php echo htmlspecialchars($dernier_velo['nom']); ?>.jpg"
                        alt="<?php echo htmlspecialchars($dernier_velo['nom']); ?>">

                </div>
                <div class="latest-bike-content">
                    <h3><?php echo htmlspecialchars($dernier_velo['nom']); ?></h3>
                    <div class="bike-meta">
                        <span class="bike-price"><?php echo number_format($dernier_velo['prix'], 2, ',', ' '); ?> €</span>
                        <span class="bike-category"><?php echo htmlspecialchars($dernier_velo['nom']); ?></span>
                        <span class="bike-size">Taille : <?php echo htmlspecialchars($dernier_velo['taille']); ?></span>
                    </div>
                    <p class="bike-description">
                        <?php echo nl2br(htmlspecialchars(substr($dernier_velo['description'], 0, 300) . '...')); ?>
                    </p>
                    <div class="bike-actions">
                        <a href="velo.php?id=<?php echo $dernier_velo['id_velo']; ?>" class="btn btn-secondary">
                            <i class="fas fa-info-circle"></i> Plus d'infos
                        </a>
                        <a href="commander.php?velo=<?php echo $dernier_velo['id_velo']; ?>" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i> Commander
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                Aucun vélo disponible pour le moment.
            </div>
        <?php endif; ?>
    </div>
</section>



<?php include 'includes/footer.php'; ?>