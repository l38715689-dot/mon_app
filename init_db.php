<?php
include 'db.php';

$errors = [];
$success = [];

// Vérifier si les tables existent, sinon les créer
$tables = [
    'fournisseurs' => "CREATE TABLE fournisseurs (
        id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
        nom_fournisseur VARCHAR(100) NOT NULL,
        adresse VARCHAR(255),
        telephone VARCHAR(20),
        email VARCHAR(100)
    )",
    
    'medicaments' => "CREATE TABLE medicaments (
        id_medicament INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) UNIQUE,
        nom_medicament VARCHAR(150) NOT NULL,
        categorie VARCHAR(50),
        prix_achat DECIMAL(10,2) NOT NULL,
        prix_vente DECIMAL(10,2) NOT NULL,
        quantite_stock INT DEFAULT 0,
        seuil_alerte INT DEFAULT 10,
        date_peremption DATE,
        id_fournisseur INT,
        FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id_fournisseur) ON DELETE SET NULL
    )",
    
    'entrees' => "CREATE TABLE entrees (
        id_entree INT AUTO_INCREMENT PRIMARY KEY,
        id_medicament INT NOT NULL,
        quantite INT NOT NULL,
        date_entree DATETIME DEFAULT CURRENT_TIMESTAMP,
        id_fournisseur INT,
        FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament),
        FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id_fournisseur)
    )",
    
    'sorties' => "CREATE TABLE sorties (
        id_sortie INT AUTO_INCREMENT PRIMARY KEY,
        id_medicament INT NOT NULL,
        quantite INT NOT NULL,
        prix_vente DECIMAL(10,2) NOT NULL,
        date_sortie DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament)
    )",
    
    'inventaire' => "CREATE TABLE inventaire (
        id_inventaire INT AUTO_INCREMENT PRIMARY KEY,
        id_medicament INT NOT NULL,
        quantite_comptee INT NOT NULL,
        date_comptage DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament) ON DELETE CASCADE
    )",
    
    'utilisateurs' => "CREATE TABLE utilisateurs (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        login VARCHAR(50) UNIQUE NOT NULL,
        mot_de_passe VARCHAR(255) NOT NULL,
        role ENUM('admin','pharmacien') NOT NULL DEFAULT 'pharmacien'
    )"
];

// Créer les tables manquantes
foreach ($tables as $table_name => $create_sql) {
    // Vérifier si la table existe
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table_name'");
    if (mysqli_num_rows($check) == 0) {
        if (mysqli_query($conn, $create_sql)) {
            $success[] = "✓ Table '$table_name' créée avec succès";
        } else {
            $errors[] = "✗ Erreur lors de la création de '$table_name': " . mysqli_error($conn);
        }
    } else {
        $success[] = "ℹ Table '$table_name' existe déjà";
    }
}

// Ajouter la colonne role si la table utilisateurs existe mais n'a pas encore ce champ
$check_role = mysqli_query($conn, "SHOW COLUMNS FROM utilisateurs LIKE 'role'");
if ($check_role && mysqli_num_rows($check_role) === 0) {
    if (mysqli_query($conn, "ALTER TABLE utilisateurs ADD COLUMN role ENUM('admin','pharmacien') NOT NULL DEFAULT 'pharmacien'")) {
        $success[] = "✓ Colonne 'role' ajoutée à la table utilisateurs";
    } else {
        $errors[] = "✗ Impossible d'ajouter la colonne 'role' : " . mysqli_error($conn);
    }
}

// Créer un compte administrateur par défaut si aucun utilisateur n'existe encore
$user_check = mysqli_query($conn, "SELECT COUNT(*) as c FROM utilisateurs");
if ($user_check && $row = mysqli_fetch_assoc($user_check)) {
    if ((int)$row['c'] === 0) {
        $default_login = 'admin';
        $default_password = 'Admin123!';
        $default_nom = 'Administrateur';
        $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO utilisateurs (nom, login, mot_de_passe, role) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $default_role = 'admin';
            mysqli_stmt_bind_param($stmt, 'ssss', $default_nom, $default_login, $hashed_password, $default_role);
            if (mysqli_stmt_execute($stmt)) {
                $success[] = "✓ Compte par défaut créé : login='$default_login', mot_de_passe='$default_password'";
            } else {
                $errors[] = "✗ Impossible de créer le compte par défaut : " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "✗ Échec de la préparation de la requête de compte par défaut : " . mysqli_error($conn);
        }
    }
} else {
    $errors[] = "✗ Impossible de vérifier l'existence des utilisateurs : " . mysqli_error($conn);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialisation Base de Données - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #146c43 0%, #198754 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-width: 700px; }
        .status-item { padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 4px solid; }
        .status-success { background: #d1e7dd; border-left-color: #198754; color: #146c43; }
        .status-error { background: #d1e7dd; border-left-color: #146c43; color: #0f5132; }
        .status-info { background: #d1e7dd; border-left-color: #198754; color: #146c43; }
        h1 { color: #146c43; margin-bottom: 30px; text-align: center; }
        .btn-next { margin-top: 20px; width: 100%; }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="bi bi-database"></i> Initialisation Base de Données</h1>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert">
            <strong>✓ Succès !</strong> Les tables ont été vérifiées/créées.
        </div>
        
        <?php foreach($success as $msg): ?>
            <div class="status-item status-success">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <strong>✗ Erreurs détectées :</strong>
        </div>
        
        <?php foreach($errors as $msg): ?>
            <div class="status-item status-error">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if (empty($errors) && !empty($success)): ?>
        <div class="alert alert-info mt-4">
            <strong>Étape suivante :</strong> Allez ajouter les données de test pour commencer à utiliser l'application.
        </div>
        
        <div class="btn-group d-flex gap-2" role="group">
            <a href="test_data.php" class="btn btn-success flex-fill">
                <i class="bi bi-plus-circle"></i> Ajouter données de test
            </a>
            <a href="fournisseurs.php" class="btn btn-primary flex-fill">
                <i class="bi bi-people"></i> Voir les fournisseurs
            </a>
            <a href="tableaudebord.php" class="btn btn-secondary flex-fill">
                <i class="bi bi-house"></i> Tableau de bord
            </a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning mt-4">
            ⚠️ Veuillez corriger les erreurs avant de continuer.
        </div>
    <?php endif; ?>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
