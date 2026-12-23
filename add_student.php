<?php
session_start();

// Vérifier si l'utilisateur est connecté et a le rôle d'admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include 'connection.php';

$error = "";  // Variable pour afficher les erreurs
$success = ""; // Variable pour afficher les messages de succès

// Traiter le formulaire quand il est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']); // Nom d'utilisateur
    $email = trim($_POST['email']);       // Adresse email
    $phone = trim($_POST['phone']);       // Numéro de téléphone
    $password = password_hash($username . "1234", PASSWORD_DEFAULT); // Mot de passe par défaut = username + "1234", haché avec password_hash()
    $role = "student"; // Rôle par défaut

    // Vérifier si le nom d'utilisateur ou l'email existent déjà
    $check_sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Erreur : Le nom d'utilisateur ou l'adresse email existent déjà.";
    } else {
        // Ajouter le nouvel étudiant avec email et téléphone
        $insert_sql = "INSERT INTO users (username, password, role, email, phone) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sssss", $username, $password, $role, $email, $phone);

        if ($insert_stmt->execute()) {
            $success = "L'étudiant a été ajouté avec succès avec comme mot de passe de connexion : " . $username . "1234";
        } else {
            $error = "Erreur lors de l'ajout : " . $conn->error;
        }

        $insert_stmt->close();
    }

    $check_stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un étudiant</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Reset et styles généraux */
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
            justify-content: center;
            align-items: center;
            color: #333;
        }

        /* Conteneur principal */
        .container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
            padding: 30px 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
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

        h1 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        /* Formulaire */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            text-align: left;
            font-weight: 600;
            color: #555;
            font-size: 0.95rem;
        }

        input {
            padding: 12px 15px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
            transition: all 0.3s ease-in-out;
        }

        input:focus {
            border-color: #42a5f5;
            box-shadow: 0px 4px 8px rgba(66, 165, 245, 0.3);
            outline: none;
        }

        button {
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #42a5f5, #1e88e5);
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            box-shadow: 0px 4px 8px rgba(66, 165, 245, 0.3);
        }

        button:hover {
            background: linear-gradient(135deg, #1e88e5, #0d47a1);
            transform: translateY(-3px);
            box-shadow: 0px 6px 12px rgba(33, 150, 243, 0.4);
        }

        /* Lien de retour */
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            font-weight: 600;
            color: #1e88e5;
            transition: all 0.3s ease-in-out;
        }

        a:hover {
            color: #0d47a1;
            transform: scale(1.05);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Ajouter un étudiant</h1>

        <?php if ($error): ?>
            <p class="message" style="color: red;"><?php echo $error; ?></p>
        <?php elseif ($success): ?>
            <p class="message" style="color: green;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form action="add_student.php" method="POST">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" placeholder="Entrez le nom d'utilisateur" required>

            <label for="email">Adresse Email :</label>
            <input type="email" id="email" name="email" placeholder="Entrez l'adresse email" required>

            <label for="phone">Numéro de Téléphone :</label>
            <input type="text" id="phone" name="phone" placeholder="Entrez le numéro de téléphone" required>

            <button type="submit">Ajouter</button>
        </form>

        <a href="admin_dashboard.php">Retour au dashboard</a>
    </div>
</body>
</html>
