<?php
// Inclure la connexion à la base de données
include 'connection.php';
// Ce fichier doit établir la connexion à la base de données et définir la variable $conn.

// Vérifier que les champs ont été saisis
if (isset($_POST['username']) && isset($_POST['password'])) {
    // Vérifie si le formulaire a envoyé des données pour 'username' et 'password'.

    // Récupérer les données du formulaire
    $username = trim($_POST['username']);
    // trim() supprime les espaces avant et après le nom d'utilisateur.
    $password = trim($_POST['password']);
    // Récupère le mot de passe tapé, sans les espaces avant et après.

    // Préparer la requête pour vérifier les identifiants
    $query = "SELECT * FROM users WHERE username = ?";
    // Requête SQL pour sélectionner l'utilisateur ayant le nom d'utilisateur fourni.

    $stmt = $conn->prepare($query);
    // Prépare la requête pour une exécution sécurisée.
    $stmt->bind_param("s", $username);
    // Lie le nom d'utilisateur comme paramètre de la requête.
    $stmt->execute();
    // Exécute la requête.
    $result = $stmt->get_result();
    // Récupère le résultat de la requête.

    $user = $result->fetch_assoc();
    // Récupère la ligne de résultat sous forme de tableau associatif, ou null si aucun utilisateur ne correspond.

    // Vérifier si l'utilisateur existe et si le mot de passe est correct
    if ($user && password_verify($password, $user['password'])) {
        // password_verify() compare le mot de passe tapé avec le hash enregistré en base.

        // Démarrer une session et enregistrer les informations de l'utilisateur
        session_start();
        // Lance une session PHP qui permettra d'enregistrer des variables de session.
        $_SESSION['username'] = $user['username'];
        // Stocke le nom d'utilisateur dans la session.
        $_SESSION['role'] = $user['role'];
        // Stocke le rôle de l'utilisateur (admin ou student) dans la session.

        // Rediriger en fonction du rôle
        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
            // Si l'utilisateur est un admin, on le redirige vers le tableau de bord admin.
        } else {
            header("Location: student_dashboard.php");
            // Sinon, l'utilisateur est un étudiant, on le redirige vers le tableau de bord étudiant.
        }
        exit();
        // Termine l'exécution du script après la redirection.

    } else {
        // Afficher un message d'erreur en cas d'échec
        echo "<p style='color:red; text-align:center;'>Erreur : Nom d'utilisateur ou mot de passe incorrect.</p>";
        // Si l'utilisateur n'existe pas ou si le mot de passe est faux, on affiche un message d'erreur.
    }

    // Fermer la connexion
    $stmt->close();
    // Ferme la requête préparée.
} else {
    // Si les champs 'username' et 'password' n'ont pas été envoyés, on affiche un message d'erreur.
    echo "<p style='color:red; text-align:center;'>Erreur : Veuillez remplir tous les champs.</p>";
}

$conn->close();
// Ferme la connexion à la base de données.
?>
