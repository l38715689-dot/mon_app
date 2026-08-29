<?php 
include 'db.php';
include_once 'session_manager.php';

require_login();
require_admin();

$message = '';
$type_message = '';

// Traiter l'ajout du fournisseur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_fournisseur'])) {
    $nom = trim($_POST['nom_fournisseur'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    // Validation
    if (empty($nom)) {
        $message = "Le nom du fournisseur est obligatoire.";
        $type_message = 'danger';
    } elseif (empty($adresse)) {
        $message = "L'adresse est obligatoire.";
        $type_message = 'danger';
    } elseif (empty($telephone)) {
        $message = "Le téléphone est obligatoire.";
        $type_message = 'danger';
    } elseif (empty($email)) {
        $message = "L'email est obligatoire.";
        $type_message = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Format d'email invalide.";
        $type_message = 'danger';
    } else {
        // Insérer dans la base de données
        $stmt = mysqli_prepare($conn, "INSERT INTO fournisseurs (nom_fournisseur, adresse, telephone, email) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssss', $nom, $adresse, $telephone, $email);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = "✓ Fournisseur ajouté avec succès!";
            $type_message = 'success';
            // Réinitialiser le formulaire
            $_POST = array();
        } else {
            $message = "Erreur lors de l'ajout: " . mysqli_error($conn);
            $type_message = 'danger';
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
    <title>Ajouter un Fournisseur - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
    .main {
        padding: 30px;
    }
    .form-container {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 0 auto;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        font-weight: 600;
        color: #146c43;
        margin-bottom: 8px;
        display: block;
    }
    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #b7d8c2;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s;
    }
    .form-group input:focus {
        border-color: #198754;
        box-shadow: 0 0 5px rgba(25, 135, 84, 0.2);
        outline: none;
    }
    .btn {
        background: #198754;
        margin-top: 15px;
        border-radius: 8px;
    }
    .btn-group {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }
    .btn-group .btn {
        flex: 1;
        padding: 12px;
        font-weight: 600;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-submit {
        background: #198754;
        color: white;
    }
    .btn-submit:hover {
        background: #146c43;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(25, 135, 84, 0.3);
    }
    .btn-cancel {
        background: #f1f8f4;
        color: #146c43;
    }
    .btn-cancel:hover {
        background: #d1e7da;
    }
    .alert {
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .form-title {
        color: #198754;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #198754;
    }
    .info-text {
        color: #2f6f4e;
        font-size: 14px;
        margin-top: 5px;
    }
    </style>
</head>
<body>
<div class="container">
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
            <a href="produits.php"><i class="bi bi-capsule"></i> Produits</a>
            <a href="entrees.php"><i class="bi bi-arrow-down"></i> Entrées</a>
            <a href="sorties.php"><i class="bi bi-arrow-up"></i> Sorties</a>
            <a href="inventaire.php"><i class="bi bi-card-checklist"></i> Inventaire</a>
            <a href="fournisseurs.php" class="active"><i class="bi bi-people"></i> Fournisseurs</a>

            <a href="facturation.php"><i class="bi bi-cart"></i> Facturation</a>
            <?php if (is_admin()): ?>
            <a href="utilisateurs.php"><i class="bi bi-person"></i> Utilisateurs</a>
            <?php endif; ?>

        </ul>

        <button class="btn btn-primary w-80 logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            Déconnexion
        </button>

    </div>

    <div class="main">
        <div class="form-container">
            <h2 class="form-title"><i class="bi bi-plus-circle"></i> Ajouter un Fournisseur</h2>
            
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo htmlspecialchars($type_message); ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nom_fournisseur"><i class="bi bi-building"></i> Nom du Fournisseur</label>
                    <input 
                        type="text" 
                        id="nom_fournisseur"
                        name="nom_fournisseur" 
                        placeholder="Ex: Pharma Global"
                        value="<?php echo htmlspecialchars($_POST['nom_fournisseur'] ?? ''); ?>"
                        required>
                    <small class="info-text">Nom de l'entreprise ou du fournisseur</small>
                </div>

                <div class="form-group">
                    <label for="adresse"><i class="bi bi-geo-alt"></i> Adresse</label>
                    <input 
                        type="text" 
                        id="adresse"
                        name="adresse" 
                        placeholder="Ex: 123 Rue du Commerce, Bamako"
                        value="<?php echo htmlspecialchars($_POST['adresse'] ?? ''); ?>"
                        required>
                    <small class="info-text">Adresse complète du fournisseur</small>
                </div>

                <div class="form-group">
                    <label for="telephone"><i class="bi bi-telephone"></i> Téléphone</label>
                    <input 
                        type="tel" 
                        id="telephone"
                        name="telephone" 
                        placeholder="Ex: +223 75 00 00 00"
                        value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>"
                        required>
                    <small class="info-text">Numéro de téléphone pour contact</small>
                </div>

                <div class="form-group">
                    <label for="email"><i class="bi bi-envelope"></i> Email</label>
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        placeholder="Ex: contact@pharmaglobal.ml"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required>
                    <small class="info-text">Adresse email pour correspondance</small>
                </div>

                <div class="btn-group">
                    <button type="submit" name="ajouter_fournisseur" class="btn btn-submit">
                        <i class="bi bi-check-lg"></i> Ajouter le Fournisseur
                    </button>
                    <a href="fournisseurs.php" class="btn btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-x-lg"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
