<?php
session_start();

// Vérifier si l'utilisateur est connecté et a le rôle d'admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrateur</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 600px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 15px;
        }

        p {
            color: #555;
            font-size: 1.2rem;
            margin-bottom: 25px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .buttons a {
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .buttons a:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            background: linear-gradient(135deg, #185a9d, #43cea2);
        }

        .logout {
            display: inline-block;
            margin-top: 20px;
            color: #dc3545;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease, transform 0.2s ease;
        }

        .logout:hover {
            color: #c82333;
            transform: scale(1.1);
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenue, Administrateur</h1>
        <p>Bonjour, vous êtes connecté en tant qu'Admin.</p>

        <div class="buttons">
            <a href="add_student.php">Ajouter un étudiant</a>
            <a href="manage_students.php">Gérer les étudiants</a>
            <a href="edit_notes.php">Gérer les notes</a>
            <a href="edit_schedule.php">Gérer l'emploi du temps</a>
        </div>

        <a href="logout.php" class="logout">Se déconnecter</a>
    </div>
</body>
</html>
