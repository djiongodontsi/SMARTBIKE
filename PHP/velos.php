<?php
// Inclure l'initialisation
require_once 'config/init.php';

// Récupérer tous les vélos
try {
    $conn = getConnection();
    $sql = "SELECT v.*, c.nom
            FROM velos v 
            LEFT JOIN categories c ON v.id_categorie = c.id_categorie 
            ORDER BY v.nom DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $velos = $stmt->fetchAll();
} catch (PDOException $e) {
    $velos = [];
    $error = "Erreur lors de la récupération des vélos : " . $e->getMessage();
}

// Récupérer les catégories pour le filtre
try {
    $sql_categories = "SELECT * FROM categories ORDER BY nom  ASC";
    $stmt_categories = $conn->prepare($sql_categories);
    $stmt_categories->execute();
    $categories = $stmt_categories->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}
?>

<?php include 'includes/header_utilisateur.php'; ?>

<section class="section">
    <div class="container">
        <h1 class="page-title">Nos vélos</h1>

        <!-- Filtres -->
        <div class="filters">
            <form method="GET" class="filter-form">
                <div class="filter-group">
                    <label for="categorie">Filtrer par catégorie :</label>
                    <select name="categorie" id="categorie" class="form-select">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?php echo $categorie['id_categorie']; ?>" <?php echo (isset($_GET['categorie']) && $_GET['categorie'] == $categorie['id_categorie']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categorie['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-secondary">Filtrer</button>
                <a href="velos.php" class="btn btn-outline">Réinitialiser</a>
            </form>
        </div>
        <!-- Liste des vélos -->
        <div class="bikes-grid">
            <?php if (count($velos) > 0): ?>
                <?php
                // Appliquer les filtres si présents
                $velos_filtres = $velos;

                if (isset($_GET['categorie']) && !empty($_GET['categorie'])) {
                    $velos_filtres = array_filter($velos_filtres, function ($velo) {
                        return $velo['id_categorie'] == $_GET['categorie'];
                    });
                }

                if (isset($_GET['prix_max']) && !empty($_GET['prix_max'])) {
                    $velos_filtres = array_filter($velos_filtres, function ($velo) {
                        return $velo['prix'] <= $_GET['prix_max'];
                    });
                }

                if (count($velos_filtres) > 0):
                    ?>
                    <?php foreach ($velos_filtres as $velo): ?>
                        <div class="bike-card">
                            <div class="bike-card-image">
                                <img src="<?php echo htmlspecialchars($velo['photo']); ?>"
                                    alt="<?php echo htmlspecialchars($velo['nom']); ?>" onerror="this.src='/TEST/images/1.jpg'">
                            </div>
                            <div class="bike-card-content">
                                <h3 class="bike-card-title"><?php echo htmlspecialchars($velo['nom']); ?></h3>
                                <div class="bike-card-meta">
                                    <span class="bike-category"><?php echo htmlspecialchars($velo['nom']); ?></span>
                                    <span class="bike-size"><?php echo htmlspecialchars($velo['taille']); ?></span>
                                    <span class="bike-color"><?php echo htmlspecialchars($velo['couleur']); ?></span>
                                </div>
                                <p class="bike-card-description">
                                    <?php echo nl2br(htmlspecialchars(substr($velo['description'], 0, 150) . '...')); ?>
                                </p>
                                <div class="bike-card-price">
                                    <?php echo number_format($velo['prix'], 2, ',', ' '); ?> €
                                </div>
                                <div class="bike-card-actions">
                                    <a href="velo.php?id=<?php echo $velo['id_velo']; ?>" class="btn btn-outline">
                                        <i class="fas fa-info-circle"></i> Plus d'infos
                                    </a>
                                    <a href="commander.php?id_velo=<?php echo $velo['id_velo']; ?>" class="btn btn-primary">
                                        <i class="fas fa-shopping-cart"></i> Commander
                                    </a>


                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-bicycle fa-3x"></i>
                        <h3>Aucun vélo ne correspond à vos critères</h3>
                        <a href="velos.php" class="btn btn-primary">Voir tous les vélos</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-warning">
                    Aucun vélo disponible pour le moment.
                </div>
            <?php endif; ?>
        </div>

        <!-- Statistiques -->
        <?php if (count($velos) > 0): ?>
            <div class="stats">
                <div class="stat">
                    <span class="stat-number"><?php echo count($velos); ?></span>
                    <span class="stat-label">Vélos disponibles</span>
                </div>
                <div class="stat">
                    <span class="stat-number">
                        <?php echo number_format(min(array_column($velos, 'prix')), 0, ',', ' '); ?> €
                    </span>
                    <span class="stat-label">À partir de</span>
                </div>
                <div class="stat">
                    <span class="stat-number">4</span>
                    <span class="stat-label">Catégories</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    // Mettre à jour l'affichage du prix maximum
    document.getElementById('prix_max').addEventListener('input', function () {
        document.getElementById('prix_max_value').textContent = this.value + ' €';
    });
</script>

<?php include 'includes/footer.php'; ?>