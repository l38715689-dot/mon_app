<?php
// setup_db.php - Script complet d'installation

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'pharmacie';

$messages = [];
$errors = [];

// 1. Se connecter SANS base de données d'abord
$conn = @mysqli_connect($DB_HOST, $DB_USER, $DB_PASS);

if (!$conn) {
    $errors[] = "❌ Impossible de se connecter à MySQL : " . mysqli_connect_error();
} else {
    $messages[] = "✓ Connexion MySQL établie";
    
    // 2. Créer la base de données si elle n'existe pas
    $create_db = "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (mysqli_query($conn, $create_db)) {
        $messages[] = "✓ Base de données '$DB_NAME' OK";
    } else {
        $errors[] = "❌ Erreur création base de données : " . mysqli_error($conn);
    }
    
    // 3. Sélectionner la base de données
    if (!mysqli_select_db($conn, $DB_NAME)) {
        $errors[] = "❌ Impossible de sélectionner la base '$DB_NAME'";
    } else {
        $messages[] = "✓ Base de données sélectionnée";
        
        // 4. Créer toutes les tables
        $tables = [
            'fournisseurs' => "CREATE TABLE IF NOT EXISTS fournisseurs (
                id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
                nom_fournisseur VARCHAR(100) NOT NULL,
                adresse VARCHAR(255),
                telephone VARCHAR(20),
                email VARCHAR(100),
                UNIQUE KEY (email)
            ) ENGINE=InnoDB",
            
            'medicaments' => "CREATE TABLE IF NOT EXISTS medicaments (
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
            ) ENGINE=InnoDB",
            
            'entrees' => "CREATE TABLE IF NOT EXISTS entrees (
                id_entree INT AUTO_INCREMENT PRIMARY KEY,
                id_medicament INT NOT NULL,
                quantite INT NOT NULL,
                date_entree DATETIME DEFAULT CURRENT_TIMESTAMP,
                id_fournisseur INT,
                FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament),
                FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id_fournisseur)
            ) ENGINE=InnoDB",
            
            'sorties' => "CREATE TABLE IF NOT EXISTS sorties (
                id_sortie INT AUTO_INCREMENT PRIMARY KEY,
                id_medicament INT NOT NULL,
                quantite INT NOT NULL,
                prix_vente DECIMAL(10,2) NOT NULL,
                date_sortie DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament)
            ) ENGINE=InnoDB",

            'inventaire' => "CREATE TABLE IF NOT EXISTS inventaire (
                id_inventaire INT AUTO_INCREMENT PRIMARY KEY,
                id_medicament INT NOT NULL,
                quantite_comptee INT NOT NULL,
                date_comptage DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (id_medicament) REFERENCES medicaments(id_medicament) ON DELETE CASCADE
            ) ENGINE=InnoDB",
            
                clinique VARCHAR(100),
                telephone_prescripteur VARCHAR(50),
                moyen_paiement VARCHAR(50),
                total_facture DECIMAL(10,2) DEFAULT 0,
                montant_amo DECIMAL(10,2) DEFAULT 0,
                montant_a_payer DECIMAL(10,2) DEFAULT 0,
                details TEXT,
                date_facture DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
            
            'utilisateurs' => "CREATE TABLE IF NOT EXISTS utilisateurs (
                id_user INT AUTO_INCREMENT PRIMARY KEY,
                nom VARCHAR(100) NOT NULL,
                login VARCHAR(50) UNIQUE NOT NULL,
                mot_de_passe VARCHAR(255) NOT NULL,
                role ENUM('admin','pharmacien') NOT NULL DEFAULT 'pharmacien'
            ) ENGINE=InnoDB"
        ];
        
        foreach ($tables as $table_name => $sql) {
            if (mysqli_query($conn, $sql)) {
                $messages[] = "✓ Table '$table_name' créée/vérifiée";
            } else {
                $errors[] = "❌ Erreur table '$table_name': " . mysqli_error($conn);
            }
        }

        // Vérifier la colonne role sur la table utilisateurs
        $check_role = mysqli_query($conn, "SHOW COLUMNS FROM utilisateurs LIKE 'role'");
        if ($check_role && mysqli_num_rows($check_role) === 0) {
            if (mysqli_query($conn, "ALTER TABLE utilisateurs ADD COLUMN role ENUM('admin','pharmacien') NOT NULL DEFAULT 'pharmacien'")) {
                $messages[] = "✓ Colonne 'role' ajoutée à la table utilisateurs";
            } else {
                $errors[] = "❌ Impossible d'ajouter la colonne 'role' : " . mysqli_error($conn);
            }
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Base de Données</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #146c43 0%, #198754 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 700px;
            width: 100%;
        }
        h1 {
            color: #146c43;
            margin-bottom: 30px;
            text-align: center;
        }
        .message-item {
            padding: 12px 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid;
            font-size: 14px;
        }
        .msg-success {
            background: #d4edda;
            border-left-color: #198754;
            color: #146c43;
        }
        .msg-error {
            background: #d1e7dd;
            border-left-color: #146c43;
            color: #0f5132;
        }
        .status-header {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
        }
        .status-ok {
            background: #d4edda;
            color: #146c43;
            border: 2px solid #198754;
        }
        .status-error {
            background: #d1e7dd;
            color: #0f5132;
            border: 2px solid #146c43;
        }
        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .btn-container a {
            flex: 1;
            min-width: 120px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>
        <i class="bi bi-hammer"></i> Installation Base de Données
    </h1>
    
    <div id="log">
        <?php foreach($messages as $msg): ?>
            <div class="message-item msg-success">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
        
        <?php foreach($errors as $err): ?>
            <div class="message-item msg-error">
                <?php echo htmlspecialchars($err); ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($errors)): ?>
        <div class="status-header status-ok">
            <i class="bi bi-check-circle"></i> ✓ Installation réussie !
        </div>
        
        <div class="btn-container">
            <a href="test_data.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Ajouter données
            </a>
            <a href="fournisseurs.php" class="btn btn-primary">
                <i class="bi bi-people"></i> Fournisseurs
            </a>
            <a href="tableaudebord.php" class="btn btn-secondary">
                <i class="bi bi-house"></i> Tableau de bord
            </a>
        </div>
    <?php else: ?>
        <div class="status-header status-error">
            <i class="bi bi-exclamation-circle"></i> ✗ Erreurs détectées
        </div>
        
        <div class="alert alert-warning mt-3">
            <strong>⚠️ Diagnostique :</strong>
            <ul class="mb-0">
                <li>Vérifiez que <strong>MySQL</strong> est démarré</li>
                <li>Vérifiez l'utilisateur <strong>'root'</strong> sans mot de passe</li>
                <li>Vérifiez l'adresse <strong>'localhost'</strong> ou <strong>'127.0.0.1'</strong></li>
            </ul>
        </div>
        
        <a href="setup_db.php" class="btn btn-warning w-100">
            <i class="bi bi-arrow-clockwise"></i> Réessayer
        </a>
    <?php endif; ?>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
