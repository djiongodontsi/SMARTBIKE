<?php

// Connexion à la base SmartBikes
include('config/database.php');
include('config/init.php');
$conn = new mysqli("localhost", "root", "", "");

if ($conn->connect_error) {
    die("Erreur connexion DB : " . $conn->connect_error);
}

$message = "";

// Si formulaire soumis
if (isset($_POST['submit'])) {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = (int) $_POST['telephone'];
    $adresse = trim($_POST['adresse']);
    $code_postal = trim($_POST['code_postal']);
    $ville = trim($_POST['ville']);
    $pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nom, prenom, email, telephone, password_hash, adresse, code_postal, ville)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $nom, $prenom, $email, $telephone, $pass_hash, $adresse, $code_postal, $ville);

    if ($stmt->execute()) {
        $message = "🎉 Inscription réussie ! Bienvenue $prenom 👋";
        // header("Location: connexion.php");  // à activer plus tard si besoin
    } else {
        $message = "⚠ Erreur d'inscription (email existant ?)";
    }
}
?>




<?php include 'includes/header.php'; ?>


<div class="inscript">


    <form method="POST">
        <h2>Créer un compte SmartBikes</h2>

        <?php if ($message != "") {
            echo "<p class='message'>$message</p>";
        } ?>

        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telephone" placeholder="Téléphone">
        <input type="password" name="password" placeholder="Mot de passe" required>

        <input type="text" name="adresse" placeholder="Adresse">
        <input type="text" name="code_postal" placeholder="Code postal">
        <input type="text" name="ville" placeholder="Ville">


        <button type="submit" name="submit">S'inscrire</button>
    </form>

</div>
<?php include 'includes/footer.php'; ?>