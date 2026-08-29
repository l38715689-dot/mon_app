<?php 
include_once 'db.php';
include_once 'session_manager.php';

require_login();

if (!is_admin()) {
    header('Location: tableaudebord.php');
    exit();
}

$current_user = get_authenticated_user($conn);
$messages = [];
$errors = [];

// Supprimer un utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    
    // Empêcher la suppression de soi-même
    if ($delete_id == $current_user['id_user']) {
        $errors[] = '❌ Vous ne pouvez pas supprimer votre propre compte';
    } else {
        $query = "DELETE FROM utilisateurs WHERE id_user = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'i', $delete_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $messages[] = '✓ Utilisateur supprimé avec succès';
        } else {
            $errors[] = '❌ Erreur lors de la suppression';
        }
        mysqli_stmt_close($stmt);
    }
}

// Récupérer tous les utilisateurs
$query = "SELECT * FROM utilisateurs ORDER BY nom ASC";
$result = mysqli_query($conn, $query);

if (!$result) {
    $errors[] = '❌ Erreur : ' . mysqli_error($conn);
    $users = [];
} else {
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .main-content {
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .page-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .page-header h1 {
            color: #146c43;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20, 108, 67, 0.3);
            color: white;
        }
        
        .users-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .users-table thead {
            background: linear-gradient(135deg, #146c43 0%, #198754 100%);
            color: black;
        }
        
        .users-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border: none;
        }
        
        .users-table td {
            padding: 15px;
            border-bottom: 1px solid #b7d8c2;
            color:black;
        }
        
        .users-table tbody tr:hover {
            background: #f1f8f4;
        }
        
        .user-id {
            color: #198754;
            font-weight: 600;
        }
        
        .user-badge {
            display: inline-block;
            background: #e8f5ee;
            color: #146c43;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .user-badge.current {
            background: #d1e7dd;
            color: #146c43;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-edit {
            background: #198754;
            color: white;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: #146c43;
            color: white;
        }
        
        .btn-delete:hover {
            transform: translateY(-2px);
            background: #0f5132;
        }
        
        .btn-profile {
            background: #198754;
            color: white;
        }
        
        .btn-profile:hover {
            transform: translateY(-2px);
            background: #146c43;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 60px;
            color: #b7d8c2;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #2f6f4e;
            margin-bottom: 20px;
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
            background: #d1e7dd;
            border-left-color: #198754;
            color: #146c43;
        }
        .btn {
        background: #198754;
        margin-top: 15px;
        border-radius: 8px;
    }
    </style>
</head>
<body>

<div class="container-fluid">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-section">
            <img src="phar.png" alt="Pharmacie logo" class="sidebar-logo">
            <h4>PHARMACIE</h4>
            <span>DE TOROKOROBOUGOU</span>
        </div>

        <ul class="menu">
            <a href="tableaudebord.php">
                <i class="bi bi-speedometer2"></i>
                Tableau de bord
            </a>
            <a href="fournisseurs.php">
                <i class="bi bi-people"></i>
                Fournisseurs
            </a>
            <a href="medicaments.php">
                <i class="bi bi-capsule"></i>
                Médicaments
            </a>
            <a href="entrees.php">
                <i class="bi bi-box-seam"></i>
                Entrées
            </a>
            <a href="sorties.php">
                <i class="bi bi-cart-check"></i>
                Sorties
            </a>
            <a href="facturation.php">
                <i class="bi bi-receipt"></i>
                Facturation
            </a>
            <a href="utilisateurs.php" class="active">
                <i class="bi bi-people-fill"></i>
                Utilisateurs
            </a>
            <hr>
            <a href="logout.php" class="btn btn-primary w-80 logout-btn">
                <i class="bi bi-box-arrow-left"></i>
                Déconnexion
            </a>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1>
                <i class="bi bi-people-fill"></i> Gestion des Utilisateurs
            </h1>
            <div class="page-header-actions">
                <a href="profil_utilisateur.php" class="btn-sm btn-profile">
                    <i class="bi bi-person-circle"></i> Mon profil
                </a>
                <a href="register.php" class="btn-add">
                    <i class="bi bi-person-plus"></i> Ajouter utilisateur
                </a>
            </div>
        </div>

        <?php foreach ($messages as $msg): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>

        <?php foreach ($errors as $err): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($err); ?>
            </div>
        <?php endforeach; ?>

        <div class="users-card">
            <?php if (empty($users)): ?>
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <p>Aucun utilisateur enregistré</p>
                    <a href="register.php" class="btn-add">
                        <i class="bi bi-person-plus"></i> Créer le premier utilisateur
                    </a>
                </div>
            <?php else: ?>
                <table class="users-table" >
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Identifiant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <span class="user-id">#<?php echo $user['id_user']; ?></span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($user['nom']); ?>
                                </td>
                                <td>
                                    <code><?php echo htmlspecialchars($user['login']); ?></code>
                                </td>
                                <td>
                                    <?php if ($user['id_user'] == $current_user['id_user']): ?>
                                        <span class="user-badge current">
                                            <i class="bi bi-check-circle"></i> Vous
                                        </span>
                                    <?php else: ?>
                                        <span class="user-badge">
                                            <i class="bi bi-person"></i> Utilisateur
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="profil_utilisateur.php?id_user=<?php echo (int) $user['id_user']; ?>" class="btn-sm btn-profile">
                                            <i class="bi bi-eye"></i> Voir
                                        </a>
                                        <?php if ($user['id_user'] != $current_user['id_user']): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_id" value="<?php echo $user['id_user']; ?>">
                                                <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Êtes-vous sûr ?')">
                                                    <i class="bi bi-trash"></i> Supprimer
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
