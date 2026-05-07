<?php
require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // Vérification des champs
    if (empty($username) || empty($email) || empty($password)) {

        $message = "Veuillez remplir tous les champs.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Email invalide.";

    } elseif ($password !== $confirmPassword) {

        $message = "Les mots de passe ne correspondent pas.";

    } else {

        // Vérifie si email existe déjà
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {

            $message = "Cet email existe déjà.";

        } else {

            // Hash du mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insertion
            $sql = "INSERT INTO users(username, email, password)
                    VALUES(?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([$username, $email, $hashedPassword])) {

                $message = "Inscription réussie 🎉";

            } else {

                $message = "Erreur lors de l'inscription.";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <form method="POST">

        <h1>Créer un compte</h1>

        <?php if($message): ?>
            <div class="message">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Nom d'utilisateur">

        <input type="date" name="birthday" placeholder="Date de naissance">
        <div class="phone-groupe">
            <select name="indicatif" id="indicatif">
                <option value="+261">+261 (Madagascar)</option>
                <option value="+33">+33 (France)</option>
                <option value="+1">+1 (USA)</option>
                <option value="+44">+44 (Royaume-Uni)</option>
                <option value="+49">+49 (Allemagne)</option>
                <option value="+34">+34 (Espagne)</option>
                <option value="+39">+39 (Italie)</option>
                <option value="+81">+81 (Japon)</option>
                <option value="+86">+86 (Chine)</option>
                <option value="+91">+91 (Inde)</option>
            </select>
            <input type="phone" name="phone" placeholder="Numéro de téléphone">
        </div>

        <input type="email" name="email" placeholder="Adresse email">

        <input type="password" name="password" placeholder="Mot de passe">

        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe">

        <button type="submit">S'inscrire</button>

    </form>

</div>

</body>
</html>