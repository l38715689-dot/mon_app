<?php include 'db.php'; 
include_once 'session_manager.php';
require_login();

// Récupérer les médicaments
$medicaments = [];
$res = mysqli_query($conn, "SELECT m.*, f.nom_fournisseur FROM medicaments m LEFT JOIN fournisseurs f ON m.id_fournisseur = f.id_fournisseur ORDER BY m.nom_medicament ASC");
if ($res) {
    $medicaments = mysqli_fetch_all($res, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médicaments - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
    body {
        background: #f1f8f4;
    }
    .main {
        background: #f1f8f4;
        padding: 30px;
    }
    .main h1 {
        margin-bottom: 20px;
        color: #146c43;
    }
    .main table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
    }
    .main table th {
        background: #198754;
        color: white;
        padding: 12px;
        text-align: left;
    }
    .main table td {
        padding: 10px 12px;
        border-bottom: 1px solid #d1e7da;
    }
    .main table tr:hover {
        background: #f1f8f4;
    }
    .btn-group-sm .btn { padding: 3px 8px; font-size: 12px; }
    .alert {  
        border-radius: 8px;
    }
    .btn {
        background: #198754;
        margin-top: 15px;
        border-radius: 8px;
    }
    .record-actions {
        white-space: nowrap;
    }
    .record-action {
        float: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        padding: 0;
        margin: 0 4px 0 0;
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
            <a href="produits.php" class="active"><i class="bi bi-capsule"></i> Produits</a>
            <a href="entrees.php"><i class="bi bi-arrow-down"></i> Entrées</a>
            <a href="sorties.php"><i class="bi bi-arrow-up"></i> Sorties</a>
            <a href="inventaire.php"><i class="bi bi-card-checklist"></i> Inventaire</a>
            <a href="fournisseurs.php"><i class="bi bi-people"></i> Fournisseurs</a>

            <a href="facturation.php"><i class="bi bi-cart"></i> Facturation</a>
            <?php if (is_admin()): ?>
            <a href="utilisateurs.php"><i class="bi bi-person"></i> Utilisateurs</a>
            <?php endif; ?>

        </ul>

        <a href="logout.php" class="btn btn-primary w-80 logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            Déconnexion
        </a>

    </div>

    <div class="main">
        <h1><i class="bi bi-capsule"></i> Médicaments</h1>
        
        <?php if (is_admin()): ?>
        <a href="ajoutmedicament.php" class="btn btn-success mb-3"><i class="bi bi-plus"></i> Ajouter un médicament</a>
        <?php endif; ?>
        
        <?php if (empty($medicaments)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Aucun médicament trouvé.
                <a href="test_data.php" class="alert-link">Ajouter des données de test</a>
            </div>
        <?php else: ?>
        <table class="table table-striped table-hover">
            <thead class="table-success">
                <tr>
                    <th><i class="bi bi-hash"></i> ID</th>
                    <th><i class="bi bi-barcode"></i> Code</th>
                    <th><i class="bi bi-capsule"></i> Libellé</th>
                    <th><i class="bi bi-tag"></i> Catégorie</th>
                    <th><i class="bi bi-currency-dollar"></i> Prix Achat</th>
                    <th><i class="bi bi-currency-dollar"></i> Prix Vente</th>
                    <th><i class="bi bi-box"></i> Stock</th>
                    <th><i class="bi bi-building"></i> Fournisseur</th>
                    <?php if (can_manage_records()): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($medicaments as $m): ?>
                <tr>
                    <td><?php echo htmlspecialchars($m['id_medicament']); ?></td>
                    <td><strong><?php echo htmlspecialchars($m['code']); ?></strong></td>
                    <td><?php echo htmlspecialchars($m['nom_medicament']); ?></td>
                    <td><?php echo htmlspecialchars($m['categorie'] ?? '-'); ?></td>
                    <td><?php echo number_format($m['prix_achat'], 2, ',', ' ') . ' FC'; ?></td>
                    <td><?php echo number_format($m['prix_vente'], 2, ',', ' ') . ' FC'; ?></td>
                    <td>
                        <span class="badge <?php echo $m['quantite_stock'] <= $m['seuil_alerte'] ? 'bg-danger' : 'bg-success'; ?>">
                            <?php echo $m['quantite_stock']; ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($m['nom_fournisseur'] ?? 'N/A'); ?></td>
                    <?php if (can_manage_records()): ?>
                    <td class="record-actions">
                        <a href="#" class="btn btn-sm btn-primary record-action" title="Modifier" aria-label="Modifier le médicament"><i class="bi bi-pencil"></i></a>
                        <a href="#" class="btn btn-sm btn-danger record-action" title="Supprimer" aria-label="Supprimer le médicament"><i class="bi bi-trash"></i></a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
