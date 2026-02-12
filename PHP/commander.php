<?php
require_once 'config/init.php';

// Connexion PDO
$host = 'localhost';
$dbname = 'smartbike';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

/* ---------------------------------------------------
   1️⃣ Vérifier que le vélo a été envoyé dans l'URL
--------------------------------------------------- */
if (!isset($_GET['id_velo']) || empty($_GET['id_velo'])) {
    die("<h2>Aucun vélo sélectionné ❌</h2>");
}

$id_velo = intval($_GET['id_velo']);

/* ---------------------------------------------------
   2️⃣ Récupérer les informations du vélo
--------------------------------------------------- */
$stmt = $pdo->prepare("SELECT * FROM velos WHERE id_velo = ?");
$stmt->execute([$id_velo]);
$velo = $stmt->fetch();

if (!$velo) {
    die("<h2>Vélo introuvable ❌</h2>");
}

/* ---------------------------------------------------
   3️⃣ Traitement du formulaire de commande (POST)
--------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $quantite = $_POST['quantite'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Récupérer prix
    $p = $pdo->prepare("SELECT prix FROM velos WHERE id_velo = ?");
    $p->execute([$id_velo]);
    $prix = $p->fetch()['prix'];

    $total = $prix * $quantite;

    // Enregistrer commande
    $insertCommande = $pdo->prepare("
        INSERT INTO commandes (date_commande, message, total, statut)
        VALUES (NOW(), ?, ?, 'en attente')
    ");
    $insertCommande->execute([$message, $total]);

    $id_commande = $pdo->lastInsertId();

    // Enregistrer détails
    $insertDetail = $pdo->prepare("
        INSERT INTO details (id_commande, id_velo, quantite, prix_unitaire)
        VALUES (?, ?, ?, ?)
    ");
    $insertDetail->execute([$id_commande, $id_velo, $quantite, $prix]);

    $messageSuccess = "Commande enregistrée.";
}
?>


<?php include 'includes/header_utilisateur.php'; ?>
<?php
// Exemple : données venant d'une base de données ou d'un formulaire précédent
$veloNom = "SmartBike X200";   // Nom du vélo
$prixVelo = 750.00;            // Prix réel du vélo

// Si réduction, code promo, etc.
$montantAPayer = $prixVelo;    // ICI tu peux appliquer un calcul si nécessaire
?>

<h2>Récapitulatif de la commande</h2>

<p><strong>Produit :</strong> <?= htmlspecialchars($veloNom) ?></p>
<p><strong>Prix :</strong> <?= number_format($prixVelo, 2, ',', ' ') ?> €</p>

<p><strong>Total :</strong> <?= number_format($montantAPayer, 2, ',', ' ') ?> €</p>



<p>Référence de commande : <?= uniqid('CMD-') ?></p>
<p>Montant payé : <?= number_format($montantAPayer, 2, ',', ' ') ?> €</p>

<section class="section">
    <div class="container">
        <h1>💳 Paiement</h1>

        <div class="payment-container">
            <!-- Récapitulatif de la commande -->
            <div class="order-summary">
                <h2>Récapitulatif de la commande</h2>
                <div id="order-items">

                    <span id="order-total-amount">
                        <?php echo number_format($velo['prix'], 2, ',', ' '); ?> €
                    </span>
                    <!-- Les articles seront ajoutés dynamiquement -->
                </div>
                <div class="order-total">
                    <strong>Total: <span id="order-total-amount">0 €</span></strong>
                </div>

                <!-- Bouton Avis -->
                <div class="avis-section">
                    <p class="avis-text">Partagez votre expérience d'achat</p>
                </div>
            </div>

            <!-- Formulaire de paiement -->
            <div class="payment-form">
                <h2>Informations de paiement</h2>

                <form id="payment-form">
                    <div class="form-section">
                        <h3>Coordonnées bancaires</h3>

                        <div class="form-group">
                            <label for="card-number">Numéro de carte</label>
                            <input type="text" id="card-number" placeholder="1234 5678 9012 3456" required
                                maxlength="19">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry-date">Date d'expiration</label>
                                <input type="text" id="expiry-date" placeholder="MM/AA" required maxlength="5">
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" placeholder="123" required maxlength="3">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="card-name">Nom sur la carte</label>
                            <input type="text" id="card-name" placeholder="John Doe" required>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Adresse de livraison</h3>

                        <div class="form-group">
                            <label for="address">Adresse</label>
                            <input type="text" id="address" placeholder="123 Rue de la Tech" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">Ville</label>
                                <input type="text" id="city" placeholder="Paris" required>
                            </div>
                            <div class="form-group">
                                <label for="zipcode">Code postal</label>
                                <input type="text" id="zipcode" placeholder="75001" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="country">Pays</label>
                            <input type="text" id="country" placeholder="France" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button>
                            ✅ Payer <?= number_format($montantAPayer, 2, ',', ' ') ?> €
                        </button>

                    </div>
                </form>
            </div>
        </div>

        <!-- Modal de confirmation -->
        <div id="confirmation-modal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2></h2>
                </div>
                <div class="modal-body">
                    <p></p>
                    <p></p>
                    <div class="order-details">
                        <p><strong>Référence de commande:</strong> <span id="order-reference"></span></p>
                        <p><strong>Montant payé:</strong> <span id="paid-amount">0 €</span></p>
                    </div>

                    <!-- Section Avis dans la confirmation -->


                </div>
                <div class="modal-actions"><a href="index.php"><button class="btn-primary" onclick="retourAccueil()">
                            🏠 Retour à l'accueil</a>

                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>