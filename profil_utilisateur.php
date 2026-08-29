<?php 
include_once 'db.php';
include_once 'session_manager.php';

require_login();

$requested_user_id = (int) ($_GET['id_user'] ?? 0);
$current_user_id = (int) $_SESSION['user_id'];

if ($requested_user_id > 0 && $requested_user_id !== $current_user_id && !is_admin()) {
    header('Location: profil_utilisateur.php');
    exit();
}

if ($requested_user_id > 0) {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM utilisateurs WHERE id_user = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $requested_user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
} else {
    $user = get_authenticated_user($conn);
}

if (!$user) {
    header('Location: tableaudebord.php');
    exit();
}

$error = '';
$success = '';

// Traiter les modifications
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nom = trim($_POST['nom']);
    $new_password = trim($_POST['new_password'] ?? '');
    $new_password_confirm = trim($_POST['new_password_confirm'] ?? '');
    
    if (empty($nom)) {
        $error = '❌ Le nom ne peut pas être vide';
    } else {
        $query = "UPDATE utilisateurs SET nom = ? WHERE id_user = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'si', $nom, $user['id_user']);
        
        if (mysqli_stmt_execute($stmt)) {
            if ((int) $user['id_user'] === $current_user_id) {
                $_SESSION['nom'] = $nom;
            }
            
            // Si changement de mot de passe
            if (!empty($new_password)) {
                if ($new_password !== $new_password_confirm) {
                    $error = '❌ Les mots de passe ne correspondent pas';
                } elseif (strlen($new_password) < 6) {
                    $error = '❌ Le mot de passe doit contenir au moins 6 caractères';
                } else {
                    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                    $query = "UPDATE utilisateurs SET mot_de_passe = ? WHERE id_user = ?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, 'si', $hashed, $user['id_user']);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $success = '✓ Profil et mot de passe mis à jour';
                        $user['nom'] = $nom;
                    }
                    mysqli_stmt_close($stmt);
                }
            } else {
                $success = '✓ Profil mis à jour avec succès';
                $user['nom'] = $nom;
            }
        } else {
            $error = '❌ Erreur lors de la mise à jour';
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .main-content {
            padding: 30px;
            display: flex;
            flex-direction: column;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
            margin: 0 auto;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #146c43 0%, #198754 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border: 3px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            margin: 0 auto 15px;
        }
        
        .profile-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        
        .profile-header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .profile-body {
            padding: 40px;
        }
        
        .info-group {
            margin-bottom: 25px;
        }
        
        .info-label {
            color: #2f6f4e;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }
        
        .info-value {
            color: #146c43;
            font-size: 16px;
            font-weight: 500;
        }
        
        .form-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #b7d8c2;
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
        
        .btn-update {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            width: 100%;
        }
        
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20, 108, 67, 0.3);
            color: white;
        }
        
        .btn-logout {
            background: #146c43;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            background: #0f5132;
            color: white;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid;
            margin-bottom: 20px;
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
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #198754;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }

            .profile-body {
                padding: 25px 20px;
            }

            .profile-header {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body >

<div >
    
    <div >
        <a href="utilisateur.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <div class="profile-card">
            <!-- Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <h1><?php echo htmlspecialchars($user['nom']); ?></h1>
                <p><i class="bi bi-at"></i> @<?php echo htmlspecialchars($user['login']); ?></p>
            </div>

            <!-- Body -->
            <div class="profile-body">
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

                <!-- Informations actuelles -->
                <div>
                    <h5 style="color: #146c43; margin-bottom: 20px;">
                        <i class="bi bi-info-circle"></i> Informations du compte
                    </h5>
                    
                    <div class="info-group">
                        <span class="info-label">Identifiant utilisateur</span>
                        <span class="info-value">#<?php echo $user['id_user']; ?></span>
                    </div>
                    
                    <div class="info-group">
                        <span class="info-label">Identifiant de connexion</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['login']); ?></span>
                    </div>
                </div>

                <!-- Formulaire de modification -->
                <div class="form-section">
                    <h5 style="color: #146c43; margin-bottom: 20px;">
                        <i class="bi bi-pencil"></i> Modifier mon profil
                    </h5>

                    <form method="POST">
                        <div class="form-group">
                            <label for="nom">
                                <i class="bi bi-person"></i> Nom complet
                            </label>
                            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="new_password">
                                <i class="bi bi-lock"></i> Nouveau mot de passe (optionnel)
                            </label>
                            <input type="password" id="new_password" name="new_password" placeholder="Laissez vide pour ne pas changer">
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirm">
                                <i class="bi bi-lock-check"></i> Confirmer le mot de passe
                            </label>
                            <input type="password" id="new_password_confirm" name="new_password_confirm" placeholder="Confirmez le nouveau mot de passe">
                        </div>

                        <button type="submit" name="update_profile" class="btn-update">
                            <i class="bi bi-check-circle"></i> Enregistrer les modifications
                        </button>
                    </form>

                    <a href="logout.php" class="btn btn-primary w-100 logout-btn">
                        <i class="bi bi-box-arrow-left"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
