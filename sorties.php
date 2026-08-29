<?php
include_once 'db.php';
include_once 'session_manager.php';

require_login();
require_add_permission();

$error = '';
$success = '';

$medicaments = [];
$derniers_sorties = [];

// Récupération de la liste des médicaments avec leur stock actuel
$result = mysqli_query($conn, "SELECT id_medicament, nom_medicament, quantite_stock FROM medicaments ORDER BY nom_medicament ASC");
if ($result) {
    $medicaments = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Traitement du formulaire d'ajout d'une sortie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_sortie'])) {
    $id_medicament = (int) ($_POST['id_medicament'] ?? 0);
    $quantite = (int) ($_POST['quantite'] ?? 0);
    $date_sortie = trim($_POST['date_sortie'] ?? '');

    $stock = 0;
    $stock_res = mysqli_query($conn, "SELECT quantite_stock FROM medicaments WHERE id_medicament = $id_medicament");
    if ($stock_res && $row = mysqli_fetch_assoc($stock_res)) {
        $stock = (int) $row['quantite_stock'];
    }

    if ($id_medicament <= 0 || $quantite <= 0 || empty($date_sortie)) {
        $error = '❌ Veuillez remplir tous les champs de la sortie.';
    } elseif ($quantite > $stock) {
        $error = '❌ Quantité demandée supérieure au stock disponible.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO sorties (id_medicament, quantite, prix_vente, date_sortie) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $prix_vente = 0;
            $prix_res = mysqli_query($conn, "SELECT prix_vente FROM medicaments WHERE id_medicament = $id_medicament");
            if ($prix_res && $prix_row = mysqli_fetch_assoc($prix_res)) {
                $prix_vente = (float) $prix_row['prix_vente'];
            }
            mysqli_stmt_bind_param($stmt, 'iids', $id_medicament, $quantite, $prix_vente, $date_sortie);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_query($conn, "UPDATE medicaments SET quantite_stock = quantite_stock - $quantite WHERE id_medicament = $id_medicament");
                $success = '✓ Sortie enregistrée avec succès.';
            } else {
                $error = '❌ Erreur lors de l’enregistrement : ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = '❌ Erreur de préparation : ' . mysqli_error($conn);
        }
    }
}

// Récupération dynamique des 10 dernières sorties enregistrées (Jointure SQL)
$query_sorties = "
    SELECT s.id_sortie, s.quantite, s.date_sortie, m.nom_medicament 
    FROM sorties s
    JOIN medicaments m ON s.id_medicament = m.id_medicament
    ORDER BY s.date_sortie DESC, s.id_sortie DESC
    LIMIT 10";
$result_sorties = mysqli_query($conn, $query_sorties);
if ($result_sorties) {
    $derniers_sorties = mysqli_fetch_all($result_sorties, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorties de Stock - Pharmacie</title>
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
    .card-custom {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
        margin-bottom: 25px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
    }
    th, td {
        padding: 12px;
        vertical-align: middle;
    }
    th {
        background: #198754;
        color: white;
    }
    input, select {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #b7d8c2;
    }
    .btn-submit {
        background: #198754;
        color: white;
        margin-top: 15px;
        border-radius: 8px;
        padding: 10px 24px;
        border: none;
        font-weight: bold;
    }
    .btn-submit:hover {
        background: #146c43;
        color: white;
    }
    .alert {
        border-radius: 10px;
    }
    .badge-qty {
        background-color: #d1e7dd;
        color: #0f5132;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
    }
    .badge-status {
        background-color: #e8f5ee;
        color: #146c43;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.85rem;
    }
    </style>
</head>
<body>
<div class="container-fluid d-flex p-0">
    <div class="sidebar">
        <div class="logo-section">
            <img src="phar.png" alt="Pharmacie logo" class="sidebar-logo">
            <h4>PHARMACIE</h4>
            <span>DE TOROKOROBOUGOU</span>
        </div>

        <ul class="menu p-0">
            <a href="tableaudebord.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
            <a href="produits.php"><i class="bi bi-capsule"></i> Produits</a>
            <a href="entrees.php"><i class="bi bi-arrow-down"></i> Entrées</a>
            <a href="sorties.php" class="active"><i class="bi bi-arrow-up"></i> Sorties</a>
            <a href="inventaire.php"><i class="bi bi-card-checklist"></i> Inventaire</a>
            <a href="fournisseurs.php"><i class="bi bi-people"></i> Fournisseurs</a>
            <a href="facturation.php"><i class="bi bi-cart"></i> Facturation</a>
            <?php if (is_admin()): ?>
            <a href="utilisateurs.php"><i class="bi bi-person"></i> Utilisateurs</a>
            <?php endif; ?>
        </ul>

        <a href="logout.php" class="btn btn-primary w-80 logout-btn">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
    </div>

    <div class="main flex-grow-1">
        <h1 class="mb-4">Sorties de stock</h1>

        <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

        <!-- Formulaire d'enregistrement d'une sortie -->
        <div class="card-custom">
            <h5 class="mb-3 text-secondary"><i class="bi bi-dash-circle me-2"></i>Nouvelle sortie de stock</h5>
            <form method="post">
                <table class="table text-dark mb-3">
                    <thead>
                        <tr>
                            <th>Médicament</th>
                            <th>Quantité sortie</th>
                            <th>Date de sortie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="id_medicament" required>
                                    <option value="">Selectionnez un medicament</option>
                                    <?php foreach ($medicaments as $med): ?>
                                        <option value="<?php echo $med['id_medicament']; ?>">
                                            <?php echo htmlspecialchars($med['nom_medicament']) . ' (stock: ' . (int) $med['quantite_stock'] . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="quantite" min="1" placeholder="Ex: 5" required>
                            </td>
                            <td>
                                <input type="date" name="date_sortie" value="<?php echo date('Y-m-d'); ?>" required>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="text-end">
                    <button type="submit" class="btn btn-submit" name="ajouter_sortie">
                        <i class="bi bi-check-lg me-1"></i> Valider
                    </button>
                </div>
            </form>
        </div>

        <!-- Tableau des dernières sorties enregistrées (Dynamique) -->
        <div class="card-custom">
            <h5 class="mb-3 text-secondary"><i class="bi bi-clock-history me-2"></i>Dernières sorties enregistrées</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Médicament</th>
                            <th>Quantité</th>
                            <th>Date de sortie</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($derniers_sorties)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Aucune sortie enregistrée pour le moment.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($derniers_sorties as $sortie): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($sortie['nom_medicament']); ?></td>
                                    <td><span class="badge-qty">-<?php echo $sortie['quantite']; ?></span></td>
                                    <td><?php echo date('d/m/Y', strtotime($sortie['date_sortie'])); ?></td>
                                    <td><span class="badge-status">Validé</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</body>
</html>