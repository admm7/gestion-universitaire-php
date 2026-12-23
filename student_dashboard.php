<?php
session_start();
// Démarre ou reprend la session afin de pouvoir utiliser la variable $_SESSION.

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: login.html");
    exit();
}
// Vérifie si l'utilisateur est connecté et s'il a le rôle "student".
// Si ce n'est pas le cas, on le redirige vers la page de connexion et on arrête l'exécution du script.

include 'connection.php';
// Inclut le fichier de connexion à la base de données, qui définit la variable $conn.

$username = $_SESSION['username'];
// Récupère le nom d'utilisateur de la session courante (celui de l'étudiant connecté).

$success = "";
$error = "";
// Initialise des variables pour afficher des messages de succès ou d'erreur plus tard.

// Récupérer les informations actuelles de l'étudiant
$query = "SELECT id, email, phone FROM users WHERE username = ?";
$stmt = $conn->prepare($query);
// Prépare une requête SQL pour obtenir l'ID, l'email et le téléphone de l'utilisateur correspondant au nom d'utilisateur en session.
$stmt->bind_param("s", $username);
// Lie le nom d'utilisateur comme paramètre à la requête.
$stmt->execute();
// Exécute la requête.
$result = $stmt->get_result();
// Récupère les résultats sous forme d'objet mysqli_result.
$user = $result->fetch_assoc();
// Récupère la première ligne de résultat sous forme de tableau associatif.
$student_id = $user['id'];
// Stocke l'ID de l'étudiant, qui servira à récupérer ses notes et son emploi du temps.
$stmt->close();
// Ferme la requête préparée.

// Récupérer les notes de l'étudiant
$notes_query = "SELECT subject, grade FROM notes WHERE student_id = ?";
$notes_stmt = $conn->prepare($notes_query);
// Prépare une requête pour récupérer la matière (subject) et la note (grade) de l'étudiant.
$notes_stmt->bind_param("i", $student_id);
// Lie l'ID de l'étudiant en tant qu'entier.
$notes_stmt->execute();
// Exécute la requête.
$notes_result = $notes_stmt->get_result();
// Récupère tous les enregistrements des notes correspondant à cet étudiant.

// Récupérer l'emploi du temps de l'étudiant
$schedule_query = "SELECT day, time, subject, room FROM schedule WHERE student_id = ?";
$schedule_stmt = $conn->prepare($schedule_query);
// Prépare une requête pour récupérer le jour, l'horaire, la matière et la salle de cours.
$schedule_stmt->bind_param("i", $student_id);
// Lie l'ID de l'étudiant.
$schedule_stmt->execute();
// Exécute la requête.
$schedule_result = $schedule_stmt->get_result();
// Récupère les créneaux de l'emploi du temps de l'étudiant.

// Traiter le formulaire de mise à jour des informations personnelles
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifie si la méthode de la requête est POST, ce qui indique que le formulaire a été soumis.

    $new_username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    // Récupère et nettoie les données du formulaire : nouveau nom d'utilisateur, email, téléphone.

    $password = !empty($_POST['password']) ? password_hash(trim($_POST['password']), PASSWORD_DEFAULT) : "";
    // Si un mot de passe a été fourni, on le hache avec password_hash(), sinon la variable $password restera vide.

    // Construire la requête SQL pour mettre à jour les informations
    if ($password) {
        // Si un nouveau mot de passe a été fourni
        $update_query = "UPDATE users SET username = ?, email = ?, phone = ?, password = ? WHERE id = ?";
    } else {
        // Si aucun mot de passe n'a été fourni, on ne met pas à jour ce champ
        $update_query = "UPDATE users SET username = ?, email = ?, phone = ? WHERE id = ?";
    }

    $stmt = $conn->prepare($update_query);
    // Prépare la requête d'update.
    if ($password) {
        $stmt->bind_param("ssssi", $new_username, $email, $phone, $password, $student_id);
        // Lie les paramètres (avec le mot de passe).
    } else {
        $stmt->bind_param("sssi", $new_username, $email, $phone, $student_id);
        // Lie les paramètres (sans le mot de passe).
    }

    if ($stmt->execute()) {
        // Si la requête s'exécute avec succès
        $success = "Vos informations ont été mises à jour avec succès.";
        // Stocke un message de succès.

        // Mettre à jour la session
        $_SESSION['username'] = $new_username;
        // Met à jour le nom d'utilisateur dans la session.
        $username = $new_username;
        // Met à jour la variable locale $username.
    } else {
        // Si une erreur se produit lors de l'exécution de la requête
        $error = "Erreur lors de la mise à jour : " . $conn->error;
        // Stocke un message d'erreur.
    }
    $stmt->close();
    // Ferme la requête préparée.
}

$conn->close();
// Ferme la connexion à la base de données.
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Étudiant</title>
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

        .container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 900px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease-in-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            color: #007bff;
            margin-bottom: 20px;
            font-size: 2.5rem;
            animation: slideIn 1.2s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        h2 {
            margin: 20px 0 10px;
            color: #444;
            font-size: 1.5rem;
        }

        /* Formulaire */
        form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        form label {
            font-weight: 600;
            text-align: left;
        }

        form input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        form input:focus {
            box-shadow: 0 0 8px rgba(66, 165, 245, 0.5);
            outline: none;
            transform: scale(1.02);
        }

        form button {
            background: linear-gradient(135deg, #43cea2, #185a9d);
            color: #fff;
            padding: 10px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        form button:hover {
            background: linear-gradient(135deg, #185a9d, #43cea2);
            transform: translateY(-3px);
            box-shadow: 0px 6px 12px rgba(66, 165, 245, 0.5);
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            animation: fadeInUp 1s ease-in-out;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: linear-gradient(135deg, #43cea2, #185a9d);
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e8f6f9;
            transition: background-color 0.3s ease-in-out;
        }

        /* Bouton Se Déconnecter */
        .logout-btn {
            display: inline-block;
            margin: 20px auto 0;
            padding: 10px 20px;
            background: linear-gradient(to right, #ff7eb3, #ff758c);
            color: white;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease-in-out;
        }

        .logout-btn:hover {
            background: linear-gradient(to right, #ff758c, #ff7eb3);
            transform: scale(1.05);
            box-shadow: 0px 6px 12px rgba(255, 117, 140, 0.5);
        }
    </style>
</head>
<body>
    <h1>Bienvenue, <?php echo htmlspecialchars($username); ?></h1>

    <h2>Modifiez vos informations personnelles</h2>
    <?php if ($success): ?>
        <p class="message"><?php echo $success; ?></p>
    <?php elseif ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST" action="student_dashboard.php">
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>

        <label for="email">Adresse Email :</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label for="phone">Numéro de Téléphone :</label>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

        <label for="password">Nouveau mot de passe (optionnel) :</label>
        <input type="password" id="password" name="password" placeholder="Laissez vide pour ne pas changer">

        <button type="submit">Mettre à jour</button>
    </form>

    <h2>Vos notes</h2>
    <?php if ($notes_result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Matière</th>
                <th>Note</th>
            </tr>
            <?php while ($row = $notes_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['grade']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Vous n'avez pas encore de notes enregistrées.</p>
    <?php endif; ?>

    <h2>Votre emploi du temps</h2>
    <?php if ($schedule_result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Jour</th>
                <th>Heure</th>
                <th>Matière</th>
                <th>Salle</th>
            </tr>
            <?php while ($row = $schedule_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['day']); ?></td>
                    <td><?php echo htmlspecialchars($row['time']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['room']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Vous n'avez pas encore d'emploi du temps enregistré.</p>
    <?php endif; ?>

    <a href="logout.php" class="logout-btn">Se déconnecter</a>

</body>
</html>
