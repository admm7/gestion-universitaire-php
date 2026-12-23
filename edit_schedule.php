<?php
session_start();
// Démarre ou reprend la session pour pouvoir utiliser $_SESSION.

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}
// Vérifie si l'utilisateur est connecté et s'il est administrateur.
// Si ce n'est pas le cas, il est redirigé vers la page login.html, puis le script s'arrête.

include 'connection.php';
// Inclut le fichier connection.php qui contient la connexion à la base de données (variable $conn).

// Ajouter ou supprimer un créneau de l'emploi du temps
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifie si la requête est de type POST, ce qui signifie qu'on tente d'ajouter ou de supprimer un créneau.

    $action = $_POST['action'];
    // Récupère l'action demandée depuis le formulaire (soit "add" pour ajouter, soit "delete" pour supprimer un créneau).

    if ($action === "add") {
        // Si l'action est "add", on ajoute un nouveau créneau.

        $student_id = intval($_POST['student_id']);
        // Convertit l'id de l'étudiant en entier et le stocke.
        $day = trim($_POST['day']);
        // Récupère le jour, en supprimant les espaces inutiles.
        $time_start = trim($_POST['time_start']);
        // Heure de début, nettoyée des espaces.
        $time_end = trim($_POST['time_end']);
        // Heure de fin, nettoyée des espaces.
        $subject = trim($_POST['subject']);
        // Matière, nettoyée des espaces.
        $room = trim($_POST['room']);
        // Salle, nettoyée des espaces.

        // Combine l'heure de début et de fin en une seule chaîne, par exemple "10:00 - 12:00"
        $time = $time_start . ' - ' . $time_end;

        $insert_query = "INSERT INTO schedule (student_id, day, time, subject, room) VALUES (?, ?, ?, ?, ?)";
        // Prépare la requête SQL pour insérer un nouveau créneau dans la table 'schedule'.

        $stmt = $conn->prepare($insert_query);
        // Prépare la requête en mode sécurisé (requête préparée).
        $stmt->bind_param("issss", $student_id, $day, $time, $subject, $room);
        // Lie les variables aux paramètres de la requête. 
        // "i" correspond à un entier (student_id), 
        // "s" correspond à une chaîne (day, time, subject, room).

        $stmt->execute();
        // Exécute la requête d'insertion.
        $success = "Créneau ajouté avec succès.";
        // Message de succès pour informer que l'ajout s'est bien passé.

        $stmt->close();
        // Ferme la requête préparée.

    } elseif ($action === "delete") {
        // Si l'action est "delete", on supprime un créneau existant.

        $schedule_id = intval($_POST['schedule_id']);
        // Convertit l'id du créneau à supprimer en entier.

        $delete_query = "DELETE FROM schedule WHERE id = ?";
        // Prépare la requête pour supprimer le créneau correspondant à l'id donné.

        $stmt = $conn->prepare($delete_query);
        // Prépare la requête en mode sécurisé.
        $stmt->bind_param("i", $schedule_id);
        // Lie l'id du créneau (entier) au paramètre de la requête.

        $stmt->execute();
        // Exécute la requête de suppression.

        $success = "Créneau supprimé avec succès.";
        // Message de succès informant que le créneau a été supprimé.

        $stmt->close();
        // Ferme la requête préparée.
    }
}

// Récupérer l'emploi du temps actuel
$schedule_query = "SELECT * FROM schedule";
// Prépare une requête pour sélectionner tous les créneaux de la table 'schedule'.

$result = $conn->query($schedule_query);
// Exécute la requête et stocke le résultat dans $result, qui contient tous les créneaux de l'emploi du temps.
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de l'Emploi du Temps</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Styles généraux */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 20px;
        }

        h1 {
            color: #ffffff;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        h2 {
            color: #fff;
            margin: 10px 0 20px;
            font-size: 1.5rem;
        }

        /* Formulaire */
        form {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
            background-color: #ffffff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
            width: 90%;
            max-width: 1000px;
        }

        form input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: box-shadow 0.3s ease;
        }

        form input:focus {
            box-shadow: 0 0 8px rgba(66, 165, 245, 0.5);
            outline: none;
        }

        form button {
            background: linear-gradient(135deg, #28a745, #218838);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        form button:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #218838, #28a745);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        /* Table */
        table {
            width: 90%;
            border-collapse: collapse;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-in-out;
        }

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

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: linear-gradient(135deg, #007BFF, #0056b3);
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e6f7ff;
            transition: background-color 0.3s ease-in-out;
        }

        /* Bouton Actions */
        .action-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            font-size: 0.9rem;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .action-btn:hover {
            background-color: #c82333;
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        /* Lien Retour */
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #007BFF, #0056b3);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        a:hover {
            transform: translateY(-3px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.3);
        }

        a:focus {
            outline: none;
        }
    </style>
</head>
<body>
    <h1>Gestion de l'Emploi du Temps</h1>

    <?php if (isset($success)) echo "<p class='message'>$success</p>"; ?>

    <h2>Ajouter un créneau</h2>
<form method="POST" action="edit_schedule.php">
    <input type="hidden" name="action" value="add">
    Étudiant ID: <input type="number" name="student_id" required>
    Jour: <input type="text" name="day" required>
    Heure: 
    <input type="time" name="time_start" required> à 
    <input type="time" name="time_end" required>
    Matière: <input type="text" name="subject" required>
    Salle: <input type="text" name="room" required>
    <button type="submit" style="background-color: #28a745;">Ajouter</button>
</form>


    <h2>Emploi du Temps Actuel</h2>
    <table>
        <tr>
            <th>Étudiant ID</th>
            <th>Jour</th>
            <th>Heure</th>
            <th>Matière</th>
            <th>Salle</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
            <td><?php echo htmlspecialchars($row['day']); ?></td>
            <td><?php echo htmlspecialchars($row['time']); ?></td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td><?php echo htmlspecialchars($row['room']); ?></td>
            <td>
                <form method="POST" action="edit_schedule.php" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="schedule_id" value="<?php echo $row['id']; ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Bouton Retour au Dashboard -->
    <a href="admin_dashboard.php">Retour au Dashboard</a>
</body>
</html>
<?php $conn->close(); ?>
