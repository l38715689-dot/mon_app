
<?php include 'db.php';
include_once 'session_manager.php';

$products = [];
$res = mysqli_query($conn, "SELECT * FROM medicaments");
if ($res) {
    $products = mysqli_fetch_all($res, MYSQLI_ASSOC);
    mysqli_free_result($res);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Inventaire</title>
    <style>
        table { width:100%; border-collapse: collapse; color:#146c43; }
        th, td { padding:8px; border:1px solid #b7d8c2; color:#146c43; }
        input[type=number]{ width:80px; }
        .btn {
        background: #198754;
        margin-top: 15px;
        border-radius: 8px;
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
            <a href="inventaire.php" class="active"><i class="bi bi-card-checklist"></i> Inventaire</a>
            <a href="fournisseurs.php"><i class="bi bi-people"></i> Fournisseurs</a>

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
        <h1>Inventaire</h1>
        <p>Affichage du stock actuel et saisie des quantités comptées.</p>

        <form method="post" id="inventoryForm">
            <table>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Quantité actuelle</th>
                    <th>Quantité comptée</th>
                    <th>Date péremption</th>
                </tr>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="5">Aucun produit trouvé (vérifiez la table `medicaments`).</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p):
                        $id = $p['id_medicament'] ?? $p['id'] ?? $p['ID'] ?? '';
                        $code = $p['code'] ?? '';
                        $name = $p['nom_medicament'] ?? $p['nom'] ?? $p['libele'] ?? $p['libelle'] ?? $p['name'] ?? '';
                        $stock = $p['quantite_stock'] ?? $p['stock'] ?? $p['quantite'] ?? 0;
                        $exp = $p['date_peremption'] ?? $p['date_expiration'] ?? $p['date'] ?? '';
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($code); ?></td>
                            <td><?php echo htmlspecialchars($name); ?></td>
                            <td><?php echo htmlspecialchars($stock); ?></td>
                            <td>
                                <input type="number" name="counts[<?php echo intval($id); ?>]" value="<?php echo intval($stock); ?>" min="0">
                            </td>
                            <td><?php echo htmlspecialchars($exp); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-primary" onclick="return confirm('Appliquer les quantités comptées et mettre à jour le stock ?')">Enregistrer l'inventaire</button>
            </div>
        </form>
    </div>

</div>
</body>
</html>