<?php
// generate_password.php
// Ce fichier sert UNIQUEMENT à générer le hash du mot de passe
// À supprimer après utilisation !

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Hash généré pour '$password' :</h2>";
echo "<textarea style='width:100%; height:100px; font-size:16px;'>$hash</textarea>";
echo "<br><br>";
echo "<h3>Requête SQL à exécuter dans phpMyAdmin :</h3>";
echo "<textarea style='width:100%; height:100px; font-size:14px;'>";
echo "UPDATE users SET password = '$hash' WHERE email IN ('admin@boutique.com', 'vendeur1@boutique.com', 'vendeur2@boutique.com', 'vendeur3@boutique.com');";
echo "</textarea>";
?>