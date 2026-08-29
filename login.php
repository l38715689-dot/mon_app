<?php 
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include_once 'db.php';
include_once 'session_manager.php';

$error = '';
$success = '';

function ensure_default_user($conn) {
    $check = mysqli_query($conn, 'SELECT COUNT(*) as c FROM utilisateurs');
    if (!$check) {
        return;
    }

    $row = mysqli_fetch_assoc($check);
    if ((int) $row['c'] > 0) {
        return;
    }

    $default_login = 'admin';
    $default_password = 'Admin123!';
    $default_nom = 'Administrateur';
    $default_role = 'admin';
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
    $default_login = 'mariama';
    $default_password = 'walett';
    $default_nom = 'utilisateur';
    $default_role = 'pharmacien';
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'INSERT INTO utilisateurs (nom, login, mot_de_passe, role) VALUES (?, ?, ?, ?)');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ssss', $default_nom, $default_login, $hashed_password, $default_role);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        // Fallback si l'ancienne table n'a pas encore de colonne role
        $stmt = mysqli_prepare($conn, 'INSERT INTO utilisateurs (nom, login, mot_de_passe) VALUES (?, ?, ?)');
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sss', $default_nom, $default_login, $hashed_password);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

ensure_default_user($conn);



// Traiter la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $login = trim($_POST['login']);
    $password = trim($_POST['mot_de_passe']);
    
    $selected_role = trim($_POST['role'] ?? 'pharmacien');
    if (empty($login)) {
        $error = '❌ Veuillez entrer votre identifiant';
    } elseif (empty($password)) {
        $error = '❌ Veuillez entrer votre mot de passe';
    } elseif (!in_array($selected_role, ['admin', 'pharmacien'], true)) {
        $error = '❌ Veuillez sélectionner un type de compte valide';
    } else {
        // Vérifier les identifiants
        $query = "SELECT id_user, nom, login, mot_de_passe, role FROM utilisateurs WHERE login = ?";
        $stmt = mysqli_prepare($conn, $query);
        $role_column_exists = true;

        if (!$stmt) {
            // Si la colonne role est absente, utiliser un fallback pour les anciennes bases
            $query = "SELECT id_user, nom, login, mot_de_passe FROM utilisateurs WHERE login = ?";
            $stmt = mysqli_prepare($conn, $query);
            $role_column_exists = false;
        }

        if (!$stmt) {
            $error = '❌ Erreur de base de données lors de la préparation de la requête';
        } else {
            mysqli_stmt_bind_param($stmt, 's', $login);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($user = mysqli_fetch_assoc($result)) {
                if (!$role_column_exists) {
                    $user['role'] = 'pharmacien';
                }

                if ($user['role'] !== $selected_role) {
                    $error = '❌ Type de compte incorrect pour cet identifiant';
                } elseif (password_verify($password, $user['mot_de_passe'])) {
                    set_user_session($user['id_user'], $user['login'], $user['nom'], $user['role']);
                    header('Location: tableaudebord.php');
                    exit();
                } else {
                    $error = '❌ Identifiant ou mot de passe incorrect';
                }
            } else {
                $error = '❌ Identifiant ou mot de passe incorrect';
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #146c43 0%, #198754 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(20, 108, 67, 0.25);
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
            font-size: 60px;
            color: #198754;
            margin-bottom: 10px;
        }
        
        .logo-container h1 {
            color: #146c43;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .logo-container p {
            color: #2f6f4e;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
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
        
        .btn-login {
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
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20, 108, 67, 0.3);
        }
        
        .alert {
            margin-bottom: 20px;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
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
        
        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #2f6f4e;
            font-size: 14px;
        }
        
        .signup-link a {
            color: #198754;
            text-decoration: none;
            font-weight: 600;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="logo-container">
            <i class="bi bi-capsule"></i>
            <h1>PHARMACIE</h1>
            <p>Gestion de Stock</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="login">
                    <i class="bi bi-person"></i> Identifiant
                </label>
                <input type="text" id="login" name="login" required autofocus placeholder="Entrez votre identifiant">
            </div>
            
            <div class="form-group">
                <label for="role">
                    <i class="bi bi-shield-lock"></i> Type de compte
                </label>
                <select id="role" name="role" class="form-control" style="width:100%; padding:12px 15px; border:2px solid #b7d8c2; border-radius:8px; color:#146c43;">
                    <option value="pharmacien">Pharmacien</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe">
                    <i class="bi bi-lock"></i> Mot de passe
                </label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required placeholder="Entrez votre mot de passe">
            </div>
            
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </form>
    
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
