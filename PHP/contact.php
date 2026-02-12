<?php
// Inclure l'initialisation
require_once 'config/init.php';

// Traitement du formulaire de contact
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation
    $nom = isset($_POST['nom']) ? sanitize($_POST['nom']) : '';
    $prenom = isset($_POST['prenom']) ? sanitize($_POST['prenom']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $message = isset($_POST['message']) ? sanitize($_POST['message']) : '';

    // Validation
    if (empty($nom)) {
        $errors[] = "Le nom est obligatoire.";
    }

    if (empty($prenom)) {
        $errors[] = "Le prénom est obligatoire.";
    }

    if (empty($email)) {
        $errors[] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide.";
    }

    if (empty($message)) {
        $errors[] = "Le message est obligatoire.";
    } elseif (strlen($message) < 10) {
        $errors[] = "Le message doit contenir au moins 10 caractères.";
    }

    // Si pas d'erreurs, enregistrer le message (ou envoyer un email)
    if (empty($errors)) {
        // Ici, on pourrait enregistrer dans une table "messages_contact"
        // Pour l'exemple, on simule l'envoi d'email

        $to = "contact@smartbike.fr";
        $subject = "Nouveau message de contact - SmartBike";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        $email_message = "
            <h2>Nouveau message de contact</h2>
            <p><strong>De :</strong> $prenom $nom</p>
            <p><strong>Email :</strong> $email</p>
            <p><strong>Message :</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        ";

        // mail($to, $subject, $email_message, $headers); // Décommentez pour envoyer réellement
        $success = true;
    }
}
?>

<?php include 'includes/header_utilisateur.php'; ?>

<section class="section">
    <div class="container">
        <h1 class="page-title">Nous contacter</h1>

        <div class="contact-container">
            <div class="contact-form">
                <h2>Envoyez-nous un message</h2>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <h3>Message envoyé avec succès !</h3>
                        <p>Merci <?php echo htmlspecialchars($prenom); ?>, nous avons bien reçu votre message.</p>
                        <p>Notre équipe vous répondra dans les plus brefs délais.</p>
                    </div>
                <?php else: ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3>Erreurs dans le formulaire :</h3>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nom" class="form-label">Nom *</label>
                                <input type="text" name="nom" id="nom" class="form-input"
                                    value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>"
                                    required>
                            </div>

                            <div class="form-group">
                                <label for="prenom" class="form-label">Prénom *</label>
                                <input type="text" name="prenom" id="prenom" class="form-input"
                                    value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-input"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="message" class="form-label">Message *</label>
                            <textarea name="message" id="message" class="form-textarea" rows="6"
                                placeholder="Votre message..."
                                required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" name="rgpd" id="rgpd" required>
                                <label for="rgpd" class="form-check-label">
                                    J'accepte que mes données soient traitées conformément à la
                                    <a href="politique-confidentialite.php" target="_blank">politique de confidentialité</a>
                                    *
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="contact-info">
                <h2>Informations de contact</h2>

                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Adresse</h3>
                        <p>EPSI - Campus de Paris<br>
                            123 Avenue du Vélo<br>
                            75015 Paris, France</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h3>Téléphone</h3>
                        <p>+33 1 23 45 67 89</p>
                        <p class="info-note">Du lundi au vendredi, 9h-19h</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>contact@smartbike.fr</p>
                        <p>support@smartbike.fr</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Horaires d'ouverture</h3>
                        <p><strong>Magasin :</strong><br>
                            Lun-Ven: 9h-19h<br>
                            Samedi: 10h-18h<br>
                            Dimanche: 10h-16h</p>

                        <p><strong>Service client :</strong><br>
                            Lun-Ven: 8h-20h<br>
                            Samedi: 9h-18h</p>
                    </div>
                </div>

                <div class="map-container">
                    <h3>Nous trouver</h3>
                    <div class="map">

                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2623.1718600974978!2d2.255940675331806!3d48.893061798267475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e665caee7aa6cb%3A0xa2669dbf6c1ea643!2sEPSI%20-%20Ecole%20d%E2%80%99ing%C3%A9nierie%20informatique%20-%20Paris!5e0!3m2!1sfr!2sfr!4v1765450388012!5m2!1sfr!2sfr"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe></iframe>
                        <p class="map-note">Note : L'adresse affichée est celle de l'EPSI pour l'exemple</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="faq-section">
            <h2>Questions fréquentes</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3><i class="fas fa-question-circle"></i> Quels sont les délais de livraison ?</h3>
                    <p>Les livraisons sont effectuées sous 48h en France métropolitaine. Pour les DOM-TOM, compter 5 à 7
                        jours ouvrés.</p>
                </div>
                <div class="faq-item">
                    <h3><i class="fas fa-question-circle"></i> Proposez-vous l'assemblage ?</h3>
                    <p>Oui, tous nos vélos sont livrés partiellement assemblés. Nous proposons un service d'assemblage
                        complet à domicile pour 49€.</p>

                </div>
            </div>
        </div>
</section>

<?php include 'includes/footer.php'; ?>