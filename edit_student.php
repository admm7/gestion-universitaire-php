<?php
session_start();
// Démarre ou reprend la session, ce qui permet d'utiliser la variable $_SESSION
// pour vérifier l'authentification et le rôle de l'utilisateur.

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}
// Vérifie si l'utilisateur est connecté et s'il est administrateur.
// Si ce n'est pas le cas, on le redirige vers la page de connexion puis on arrête le script.

include 'connection.php';
// Inclut le fichier de connexion à la base de données (fichier qui initialise $conn).

$error = "";
$success = "";
// Initialise des variables pour afficher d'éventuels messages d'erreur ou de succès.


// Vérifier si l'ID est passé via GET
if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit();
}
// Si aucun 'id' n'est passé dans l'URL, on redirige vers la page manage_students.php et on arrête le script.

$id = $_GET['id'];
// Récupère l'ID de l'étudiant depuis l'URL (GET).


// Récupérer les informations actuelles de l'étudiant
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($id)) {
    // Vérifie que la méthode de la requête est GET et que $id est bien défini.
    $query = "SELECT username, email, phone FROM users WHERE id = ?";
    // Prépare une requête pour sélectionner le nom d'utilisateur, l'email et le téléphone de l'utilisateur correspondant à l'ID donné.

    $stmt = $conn->prepare($query);
    // Prépare la requête pour une exécution sécurisée (requête préparée).
    $stmt->bind_param("i", $id);
    // Lie la variable $id comme paramètre à la requête ("i" pour entier).
    $stmt->execute();
    // Exécute la requête.
    $result = $stmt->get_result();
    // Récupère le résultat de la requête.

    if ($result->num_rows > 0) {
        // Si au moins un résultat est retourné...
        $user = $result->fetch_assoc();
        // ...on récupère la ligne sous forme de tableau associatif dans $user.
    } else {
        $error = "Aucun utilisateur trouvé avec cet ID.";
        // Si aucun utilisateur n'est trouvé, on stocke un message d'erreur.
    }
    $stmt->close();
    // Ferme la requête préparée.
}


// Traiter le formulaire pour la mise à jour
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Si la requête est de type POST, cela veut dire que l'on a soumis le formulaire de mise à jour.

    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    // Récupère et nettoie les données du formulaire.

    // Validation basique
    if (empty($username) || empty($email) || empty($phone)) {
        $error = "Tous les champs sont obligatoires.";
        // Vérifie que tous les champs sont remplis, sinon stocke un message d'erreur.
    } else {
        $update_query = "UPDATE users SET username = ?, email = ?, phone = ? WHERE id = ?";
        // Prépare une requête pour mettre à jour le nom d'utilisateur, l'email et le téléphone de l'utilisateur avec l'ID donné.

        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssi", $username, $email, $phone, $id);
        // Lie les valeurs aux paramètres de la requête ("s" pour chaîne, "i" pour entier).

        if ($stmt->execute()) {
            $success = "Informations mises à jour avec succès.";
            // Si la mise à jour réussit, on stocke un message de succès.

            header("Location: manage_students.php");
            exit();
            // Redirige vers la page manage_students.php après la mise à jour et arrête le script.
        } else {
            $error = "Erreur : " . $conn->error;
            // Si une erreur se produit lors de la mise à jour, on stocke un message d'erreur contenant le détail.
        }
        $stmt->close();
        // Ferme la requête préparée.
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant</title>
    <style>
        /* Reset de base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e3f2fd, #e1f5fe);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #333;
        }

        /* Conteneur principal */
        .container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
            padding: 30px 40px;
            width: 100%;
            max-width: 500px;
            animation: slideIn 0.8s ease-in-out;
        }

        @keyframes slideIn {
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
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Formulaire */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }

        input {
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        input:focus {
            background: #e3f2fd;
            border-color: #2196f3;
            box-shadow: 0 4px 8px rgba(33, 150, 243, 0.2);
            outline: none;
        }

        /* Bouton */
        button {
            padding: 12px;
            font-size: 16px;
            background: linear-gradient(to right, #42a5f5, #1e88e5);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0px 4px 6px rgba(66, 165, 245, 0.2);
            transition: all 0.3s ease-in-out;
        }

        button:hover {
            background: linear-gradient(to right, #1e88e5, #0d47a1);
            transform: translateY(-2px);
            box-shadow: 0px 6px 12px rgba(33, 150, 243, 0.4);
        }

        /* Message */
        .message {
            margin-top: 10px;
            text-align: center;
            font-weight: bold;
        }

        .message.success {
            color: #2e7d32;
        }

        .message.error {
            color: #d32f2f;
        }

        /* Lien retour */
        a {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            color: #2196f3;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #0d47a1;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modifier un étudiant</h1>

        <?php if ($error): ?>
            <p class="message"><?php echo $error; ?></p>
        <?php elseif ($success): ?>
            <p class="message" style="color: green;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST" action="edit_student.php?id=<?php echo $id; ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>

            <label for="email">Adresse email :</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>

            <label for="phone">Numéro de téléphone :</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>

            <button type="submit">Mettre à jour</button>
        </form>

        <a href="manage_students.php">Retour</a>
    </div>
</body>
</html>

<?php
$conn->close();
?>
