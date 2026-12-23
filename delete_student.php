<?php
session_start(); 
// Démarre ou reprend une session.
// Cela nous permet d'accéder à la superglobale $_SESSION pour vérifier le statut de connexion et le rôle de l'utilisateur.

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}
// Vérifie si l'utilisateur est connecté ET si son rôle est "admin".
// Si l'utilisateur n'est pas connecté ou n'est pas administrateur, on le redirige vers la page de connexion
// et on arrête l'exécution du script.

include 'connection.php';
// Inclut le fichier de connexion à la base de données qui prépare la variable $conn pour les opérations SQL.

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Vérifie si un paramètre 'id' a été passé dans l'URL (via la méthode GET).
    // Si oui, on le stocke dans $id. Cet identifiant servira à cibler l'étudiant à supprimer.

    // Supprimer les dépendances dans la table "schedule"
    $delete_schedule_query = "DELETE FROM schedule WHERE student_id = ?";
    // Prépare une requête SQL pour supprimer tous les enregistrements associés à cet étudiant dans "schedule".
    $stmt_schedule = $conn->prepare($delete_schedule_query);
    $stmt_schedule->bind_param("i", $id);
    // Lie la variable $id (de type entier) au paramètre de la requête.
    $stmt_schedule->execute();
    // Exécute la requête de suppression dans "schedule".
    $stmt_schedule->close();
    // Ferme la déclaration préparée pour "schedule".

    // Supprimer les dépendances dans la table "notes" (si existantes)
    $delete_notes_query = "DELETE FROM notes WHERE student_id = ?";
    // Prépare une requête SQL pour supprimer tous les enregistrements associés à cet étudiant dans "notes".
    $stmt_notes = $conn->prepare($delete_notes_query);
    $stmt_notes->bind_param("i", $id);
    // Lie la variable $id comme paramètre pour la requête sur "notes".
    $stmt_notes->execute();
    // Exécute la requête de suppression dans "notes".
    $stmt_notes->close();
    // Ferme la déclaration préparée pour "notes".

    // Ensuite, supprimer l'étudiant de la table "users"
    $delete_user_query = "DELETE FROM users WHERE id = ?";
    // Prépare une requête SQL pour supprimer l'utilisateur correspondant à l'id donné dans la table "users".
    $stmt_user = $conn->prepare($delete_user_query);
    $stmt_user->bind_param("i", $id);
    // Lie la variable $id comme paramètre pour la requête sur "users".

    if ($stmt_user->execute()) {
        // Si la suppression de l'utilisateur a réussi, on redirige vers la page "manage_students.php".
        header("Location: manage_students.php");
        exit();
    } else {
        // Si une erreur survient lors de la suppression, on affiche un message d'erreur.
        echo "Erreur lors de la suppression : " . $conn->error;
    }
} else {
    // Si l'id n'a pas été fourni dans l'URL, on affiche un message indiquant que l'id manque.
    echo "ID manquant.";
}

$conn->close();
// Ferme la connexion à la base de données.
?>
