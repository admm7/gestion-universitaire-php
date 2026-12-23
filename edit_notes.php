<?php
session_start(); 
// Démarre ou reprend une session pour pouvoir utiliser $_SESSION.
// Cela permet de vérifier si l'utilisateur est connecté et son rôle.

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}
// Vérifie si l'utilisateur est connecté et s'il est administrateur.
// Si ce n'est pas le cas, il est redirigé vers la page de connexion et le script s'arrête.

include 'connection.php';
// Inclut le fichier de connexion à la base de données qui définira la variable $conn.

// Ajouter une nouvelle note
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === "add") {
    // Vérifie si la requête est de type POST, si le paramètre 'action' est défini
    // et si sa valeur est "add". Cela signifie que l'on veut ajouter une nouvelle note.

    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $grade = $_POST['grade'];
    // Récupère l'identifiant de l'étudiant, la matière et la note depuis le formulaire.

    $insert_query = "INSERT INTO notes (student_id, subject, grade) VALUES (?, ?, ?)";
    // Prépare la requête SQL d'insertion d'une nouvelle note pour un étudiant donné, dans une matière donnée, avec la note indiquée.

    $stmt = $conn->prepare($insert_query);
    // Prépare la requête avec le mécanisme de requêtes préparées pour éviter les injections SQL.
    $stmt->bind_param("isd", $student_id, $subject, $grade);
    // Lie les paramètres à la requête. 
    // "i" pour un entier (student_id), 
    // "s" pour une chaîne (subject), 
    // "d" pour un nombre décimal/flottant (grade).

    if ($stmt->execute()) {
        $success = "Note ajoutée avec succès.";
        // Si l'exécution réussit, on stocke un message de succès dans $success.
    } else {
        $error = "Erreur lors de l'ajout de la note.";
        // Si l'exécution échoue, on stocke un message d'erreur dans $error.
    }
    $stmt->close();
    // Ferme la requête préparée.
}

// Mettre à jour une note existante
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === "update") {
    // Vérifie si la requête est de type POST, si 'action' est défini,
    // et s'il vaut "update". Cela signifie qu'on souhaite modifier une note existante.

    $note_id = $_POST['note_id'];
    $new_grade = $_POST['grade'];
    // Récupère l'id de la note à modifier et la nouvelle note (valeur).

    $update_query = "UPDATE notes SET grade = ? WHERE id = ?";
    // Prépare la requête de mise à jour de la note.

    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("di", $new_grade, $note_id);
    // Lie les paramètres : "d" pour la nouvelle note (décimal), "i" pour l'identifiant de la note (entier).

    if ($stmt->execute()) {
        $success = "Note mise à jour avec succès.";
        // Si la mise à jour réussit, on stocke un message de succès dans $success.
    } else {
        $error = "Erreur lors de la mise à jour.";
        // En cas d'échec, on stocke un message d'erreur dans $error.
    }
    $stmt->close();
    // Ferme la requête préparée.
}

// Récupérer les étudiants et leurs notes
$notes_query = "SELECT n.id, u.username, n.subject, n.grade 
                FROM notes n 
                JOIN users u ON n.student_id = u.id 
                WHERE u.role = 'student'";
// Prépare une requête pour sélectionner toutes les notes, 
// en joignant la table 'users' pour récupérer le nom d'utilisateur (username) de l'étudiant concerné.
// On filtre uniquement sur les utilisateurs ayant le rôle 'student'.

$notes_result = $conn->query($notes_query);
// Exécute la requête et stocke le résultat dans $notes_result.

$conn->close();
// Ferme la connexion à la base de données.
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Reset général */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        h1, h2 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Formulaire d'ajout */
        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 8px 12px rgba(0, 0, 0, 0.2);
            margin: 20px 0;
            animation: fadeIn 1s ease-in-out;
        }

        form input, form button {
            padding: 10px 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        form input:focus {
            box-shadow: 0 0 8px rgba(66, 165, 245, 0.3);
            outline: none;
        }

        form button {
            background: linear-gradient(135deg, #28a745, #218838);
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease-in-out;
        }

        form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(40, 167, 69, 0.3);
        }

        /* Table de notes */
        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: fadeIn 1.2s ease-in-out;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e3f2fd;
            transition: background-color 0.3s ease-in-out;
        }

        td input {
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: all 0.3s ease-in-out;
        }

        td input:focus {
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
            outline: none;
        }

        /* Boutons */
        .update-btn {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .update-btn:hover {
            background: linear-gradient(135deg, #e0a800, #c69500);
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Retour au dashboard */
        .back-btn {
            margin-top: 15px;
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #007bff, #0056b3);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }
    </style>
</head>
<body>
    <h1>Gestion des Notes</h1>

    <!-- Messages de succès ou d'erreur -->
    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <!-- Formulaire pour ajouter une nouvelle note -->
    <h2>Ajouter une Note</h2>
    <form method="POST" action="edit_notes.php">
        <input type="hidden" name="action" value="add">
        <input type="number" name="student_id" placeholder="Étudiant ID" required>
        <input type="text" name="subject" placeholder="Matière" required>
        <input type="number" step="0.01" name="grade" placeholder="Note" required>
        <button type="submit">Ajouter</button>
    </form>

    <!-- Tableau des notes existantes -->
    <h2>Notes Actuelles</h2>
    <table>
        <tr>
            <th>Étudiant</th>
            <th>Matière</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $notes_result->fetch_assoc()): ?>
        <tr>
            <form method="POST" action="edit_notes.php">
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                <td>
                    <input type="number" step="0.01" name="grade" value="<?php echo htmlspecialchars($row['grade']); ?>" required>
                </td>
                <td>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="note_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="update">Mettre à jour</button>
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Bouton retour -->
    <div style="text-align: center;">
        <a href="admin_dashboard.php" class="back-btn">Retour au Dashboard</a>
    </div>
</body>
</html>

