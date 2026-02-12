<?php
// Inclure l'initialisation
require_once 'config/init.php';

// Vérifier si l'ID du vélo est présent
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: velos.php');
    exit();
}

$velo_id = intval($_GET['id']);

// Récupérer les détails du vélo
try {
    $conn = getConnection();
    $sql = "SELECT v.*, c.nom
            FROM velos v 
            LEFT JOIN categories c ON v.id_categorie = c.id_categorie 
            WHERE v.id_velo = ? order by v.id_velo DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$velo_id]);
    $velo = $stmt->fetch();

    if (!$velo) {
        header('Location: velos.php');
        exit();
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<?php include 'includes/header_utilisateur.php'; ?>

<section class="section">
    <div class="container">
        <!-- Fil d'Ariane -->
        <nav class="breadcrumb">
            <a href="index.php">Accueil</a> >
            <a href="velos.php">Vélos</a> >
            <span><?php echo htmlspecialchars($velo['nom']); ?></span>
        </nav>

        <!-- Détails du vélo -->
        <div class="bike-detail">
            <!-- Galerie d'images -->
            <div class="bike-gallery">
                <div class="main-image">
                    <img src="<?php echo $velo['photo']; ?>" alt="<?php echo $velo['nom']; ?>" id="mainImage">
                </div>
                <!-- Images supplémentaires (pourrait être dynamique depuis la base) -->

            </div>

            <!-- Informations du vélo -->
            <div class="bike-info">
                <h1 class="bike-title"><?php echo htmlspecialchars($velo['nom']); ?></h1>

                <div class="bike-price-large">
                    <?php echo number_format($velo['prix'], 2, ',', ' '); ?> €
                </div>

                <div class="bike-category-tag">
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($velo['nom']); ?>
                </div>

                <div class="bike-specs">
                    <div class="spec">
                        <i class="fas fa-ruler"></i>
                        <span class="spec-label">Taille :</span>
                        <span class="spec-value"><?php echo htmlspecialchars($velo['taille']); ?></span>
                    </div>
                    <div class="spec">
                        <i class="fas fa-palette"></i>
                        <span class="spec-label">Couleur :</span>
                        <span class="spec-value"><?php echo htmlspecialchars($velo['couleur']); ?></span>
                    </div>
                    <div class="spec">
                        <i class="fas fa-battery-full"></i>
                        <span class="spec-label">Autonomie :</span>
                        <span class="spec-value">Jusqu'à 80 km</span>
                    </div>
                    <div class="spec">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="spec-label">Vitesse max :</span>
                        <span class="spec-value">25 km/h</span>
                    </div>
                </div>

                <div class="bike-description-full">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($velo['description'])); ?></p>
                </div>

                <div class="bike-features">
                    <h3>Caractéristiques principales</h3>
                    <ul>
                        <li><i class="fas fa-check"></i> Moteur électrique 250W</li>
                        <li><i class="fas fa-check"></i> Batterie lithium-ion 36V</li>
                        <li><i class="fas fa-check"></i> Charge rapide (4h)</li>
                        <li><i class="fas fa-check"></i> Éclairage LED intégré</li>
                        <li><i class="fas fa-check"></i> Freins à disque hydrauliques</li>
                        <li><i class="fas fa-check"></i> Écran LCD avec contrôleur</li>
                        <li><i class="fas fa-check"></i> Garantie 3 ans</li>
                    </ul>
                </div>

                <!-- Actions -->
                <div class="bike-actions-large">
                    <a href="commander.php?id_velo=<?php echo $velo['id_velo']; ?>" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Commander Maintenant
                    </a>

                    </a>

                    <button class="btn btn-outline btn-large" onclick="addToWishlist(<?php echo $velo['id_velo']; ?>)">
                        <i class="far fa-heart"></i> Ajouter aux favoris
                    </button>
                </div>

                <!-- Garanties -->
                <div class="warranties">
                    <div class="warranty">
                        <i class="fas fa-shipping-fast"></i>
                        <span>Livraison gratuite sous 48h</span>
                    </div>
                    <div class="warranty">
                        <i class="fas fa-undo"></i>
                        <span>Retour gratuit sous 30 jours</span>
                    </div>
                    <div class="warranty">
                        <i class="fas fa-shield-alt"></i>
                        <span>Garantie 3 ans</span>
                    </div>
                </div>
            </div>
        </div>


    </div>
    </div>
</section>

<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
        // Mettre à jour la classe active
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.classList.remove('active');
        });
        event.target.classList.add('active');
    }

    function addToWishlist(veloId) {
        alert('Vélo ' + veloId + ' ajouté aux favoris !');
        // Ici, on pourrait ajouter une requête AJAX pour enregistrer en base
    }
</script>

<?php include 'includes/footer.php'; ?>