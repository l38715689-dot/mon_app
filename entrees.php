<?php
include_once 'db.php';
include_once 'session_manager.php';

require_login();
require_add_permission();

$error = '';
$success = '';

$medicaments = [];
$fournisseurs = [];
$derniers_approvisionnements = [];

// Récupération de la liste des médicaments
$result = mysqli_query($conn, "SELECT id_medicament, nom_medicament FROM medicaments ORDER BY nom_medicament ASC");
if ($result) {
    $medicaments = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Récupération de la liste des fournisseurs
$result = mysqli_query($conn, "SELECT id_fournisseur, nom_fournisseur FROM fournisseurs ORDER BY nom_fournisseur ASC");
if ($result) {
    $fournisseurs = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_entree'])) {
    $id_medicament = (int) ($_POST['id_medicament'] ?? 0);
    $id_fournisseur = (int) ($_POST['id_fournisseur'] ?? 0);
    $quantite = (int) ($_POST['quantite'] ?? 0);
    $date_entree = trim($_POST['date_entree'] ?? '');

    if ($id_medicament <= 0 || $id_fournisseur <= 0 || $quantite <= 0 || empty($date_entree)) {
        $error = '❌ Veuillez remplir tous les champs de l’entrée.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO entrees (id_medicament, quantite, date_entree, id_fournisseur) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'iisi', $id_medicament, $quantite, $date_entree, $id_fournisseur);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_query($conn, "UPDATE medicaments SET quantite_stock = quantite_stock + $quantite WHERE id_medicament = $id_medicament");
                $success = '✓ Entrée enregistrée avec succès.';
            } else {
                $error = '❌ Erreur lors de l’enregistrement : ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = '❌ Erreur de préparation : ' . mysqli_error($conn);
        }
    }
}

// Récupération de l'historique des 10 dernières entrées (Jointure SQL)
$query_historique = "
    SELECT e.id_entree, e.quantite, e.date_entree, m.nom_medicament, f.nom_fournisseur 
    FROM entrees e
    JOIN medicaments m ON e.id_medicament = m.id_medicament
    JOIN fournisseurs f ON e.id_fournisseur = f.id_fournisseur
    ORDER BY e.date_entree DESC, e.id_entree DESC
    LIMIT 10";
$result_historique = mysqli_query($conn, $query_historique);
if ($result_historique) {
    $derniers_approvisionnements = mysqli_fetch_all($result_historique, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approvisionnement - Pharmacie</title>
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
        border-collapse: collapse;
        margin-top: 10px;
        width: 100%;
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
        background-color: #e8f5ee;
        color: #146c43;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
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
            <a href="entrees.php" class="active"><i class="bi bi-arrow-down"></i> Entrées</a>
            <a href="sorties.php"><i class="bi bi-arrow-up"></i> Sorties</a>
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
        <h1 class="mb-4">Approvisionnement</h1>

        <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

        <!-- Formulaire d'ajout -->
        <div class="card-custom">
            <h5 class="mb-3 text-secondary"><i class="bi bi-plus-circle me-2"></i>Nouvelle entrée en stock</h5>
            <form method="post">
                <table class="table text-dark mb-3">
                    <thead>
                        <tr>
                            <th>Médicament</th>
                            <th>Fournisseur</th>
                            <th>Quantité</th>
                            <th>Date d’entrée</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="id_medicament" required>
                                    <option value="">--Selectionnez un medicament--</option>
                                    <?php foreach ($medicaments as $med): ?>
                                        <option value="<?php echo $med['id_medicament']; ?>"><?php echo htmlspecialchars($med['nom_medicament']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="id_fournisseur" required>
                                    <option value="">--Selectionnez un fournisseur--</option>
                                    <?php foreach ($fournisseurs as $f): ?>
                                        <option value="<?php echo $f['id_fournisseur']; ?>"><?php echo htmlspecialchars($f['nom_fournisseur']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="quantite" min="1" placeholder="Ex: 50" required>
                            </td>
                            <td>
                                <input type="date" name="date_entree" value="<?php echo date('Y-m-d'); ?>" required>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="text-end">
                    <button type="submit" class="btn btn-submit" name="ajouter_entree">
                        <i class="bi bi-check-lg me-1"></i> Enregistrer l’entrée
                    </button>
                </div>
            </form>
        </div>

        <!-- Tableau des derniers approvisionnements -->
        <div class="card-custom">
            <h5 class="mb-3 text-secondary"><i class="bi bi-clock-history me-2"></i>Derniers approvisionnements</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date d'entrée</th>
                            <th>Médicament</th>
                            <th>Fournisseur</th>
                            <th>Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($derniers_approvisionnements)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Aucune entrée enregistrée pour le moment.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($derniers_approvisionnements as $entree): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($entree['date_entree'])); ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($entree['nom_medicament']); ?></td>
                                    <td><?php echo htmlspecialchars($entree['nom_fournisseur']); ?></td>
                                    <td><span class="badge-qty">+<?php echo $entree['quantite']; ?></span></td>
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