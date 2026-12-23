<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include 'connection.php';

// Récupérer tous les étudiants avec email et téléphone
$query = "SELECT id, username, role, email, phone FROM users WHERE role = 'student'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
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
            text-align: center;
            padding: 20px;
        }

        h1 {
            color: #ffffff;
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Tableau */
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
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
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: linear-gradient(135deg, #007BFF, #0056b3);
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e6f7ff;
            transition: background-color 0.3s ease;
        }

        /* Bouton Ajouter */
        .add-button {
            display: inline-block;
            margin: 20px auto;
            text-decoration: none;
            background: linear-gradient(135deg, #28a745, #218838);
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(40, 167, 69, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .add-button:hover {
            background: linear-gradient(135deg, #218838, #28a745);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(40, 167, 69, 0.5);
        }

        /* Liens */
        a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        /* Bouton Déconnexion */
        .logout {
            display: inline-block;
            margin: 20px auto;
            text-decoration: none;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(220, 53, 69, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .logout:hover {
            background: linear-gradient(135deg, #c82333, #dc3545);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(220, 53, 69, 0.5);
        }
    </style>
</head>
<body>
    <h1>Gestion des étudiants</h1>

    <!-- Bouton pour ajouter un étudiant -->
    <a href="add_student.php" class="add-button">Ajouter un étudiant</a>

    <!-- Tableau des étudiants -->
    <table>
        <tr>
            <th>ID</th>
            <th>Nom d'utilisateur</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo $row['role']; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>">Modifier</a> |
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- Bouton Déconnexion -->
    <a href="logout.php" class="logout">Se déconnecter</a>
    <div style="text-align: center; margin-top: 20px;">
    <a href="admin_dashboard.php" style="
        text-decoration: none;
        background-color: #007BFF;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: bold;
    ">Retour au Dashboard</a>
</div>

</body>
</html>
<?php
$conn->close();
?>
