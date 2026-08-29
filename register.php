<?php 
include_once 'db.php';
include_once 'session_manager.php';

$error = '';
$success = '';

// Traiter l'enregistrement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nom = trim($_POST['nom']);
    $login = trim($_POST['login']);
    $password = trim($_POST['mot_de_passe']);
    $password_confirm = trim($_POST['mot_de_passe_confirm']);
    
    // Validations
    if (empty($nom)) {
        $error = '❌ Veuillez entrer votre nom';
    } elseif (empty($login)) {
        $error = '❌ Veuillez entrer un identifiant';
    } elseif (strlen($login) < 3) {
        $error = '❌ L\'identifiant doit contenir au moins 3 caractères';
    } elseif (empty($password)) {
        $error = '❌ Veuillez entrer un mot de passe';
    } elseif (strlen($password) < 6) {
        $error = '❌ Le mot de passe doit contenir au moins 6 caractères';
    } elseif ($password !== $password_confirm) {
        $error = '❌ Les mots de passe ne correspondent pas';
    } else {
        // Vérifier si le login existe
        $query = "SELECT id_user FROM utilisateurs WHERE login = ?";
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            $error = '❌ Erreur de préparation de la requête: ' . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, 's', $login);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
        
            if (mysqli_num_rows($result) > 0) {
                $error = '❌ Cet identifiant existe déjà';
            } else {
                // Insérer le nouvel utilisateur avec le rôle Pharmacien par défaut
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $default_role = 'pharmacien';
                $query = "INSERT INTO utilisateurs (nom, login, mot_de_passe, role) VALUES (?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $query);
                if (!$stmt) {
                    $error = '❌ Erreur de préparation de la requête: ' . mysqli_error($conn);
                } else {
                    mysqli_stmt_bind_param($stmt, 'ssss', $nom, $login, $hashed_password, $default_role);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $success = '✓ Compte créé avec succès ! Redirection vers connexion...';
                        header("Refresh: 2; url=login.php");
                    } else {
                        $error = '❌ Erreur lors de la création du compte : ' . mysqli_error($conn);
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #05f197 0%, #1dc96a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo-container i {
            font-size: 50px;
            color: #198754;
            margin-bottom: 10px;
        }
        
        .logo-container h1 {
            color: #146c43;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .logo-container p {
            color: #2f6f4e;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #146c43;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #b7d8c2;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.15);
        }
        
        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        
        .alert {
            margin-bottom: 20px;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid;
        }
        
        .alert-danger {
            background: #d1e7dd;
            border-left-color: #146c43;
            color: #0f5132;
        }
        
        .alert-success {
            background: #d4edda;
            border-left-color: #198754;
            color: #146c43;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #2f6f4e;
            font-size: 14px;
        }
        
        .login-link a {
            color: #198754;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <div class="logo-container">
            <i class="bi bi-person-plus"></i>
            <h1>INSCRIPTION</h1>
            <p>Créer un compte</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="nom">
                    <i class="bi bi-person"></i> Nom complet
                </label>
                <input type="text" id="nom" name="nom" required placeholder="Entrez votre nom">
            </div>
            
            <div class="form-group">
                <label for="login">
                    <i class="bi bi-at"></i> Identifiant
                </label>
                <input type="text" id="login" name="login" required placeholder="Choisissez un identifiant">
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe">
                    <i class="bi bi-lock"></i> Mot de passe
                </label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required placeholder="Min. 6 caractères">
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe_confirm">
                    <i class="bi bi-lock-check"></i> Confirmer
                </label>
                <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" required placeholder="Confirmez le mot de passe">
            </div>
            
            <button type="submit" name="register" class="btn-register">
                <i class="bi bi-check-circle"></i> Créer mon compte
            </button>
        </form>
        
        <div class="login-link">
            Vous avez un compte ? <a href="login.php">Se connecter</a>
        </div>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
