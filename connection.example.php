<?php
// Copier ce fichier sous le nom connection.php, puis remplir avec ses propres identifiants.
$servername = "localhost";            // Serveur MySQL
$username = "votre_utilisateur";      // Nom d'utilisateur MySQL
$password = "votre_mot_de_passe";     // Mot de passe MySQL
$dbname = "universite";               // Nom de la base de données

// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>
