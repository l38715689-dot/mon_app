<?php
include_once 'db.php';
include_once 'session_manager.php';

require_login();

$user = get_authenticated_user($conn);

$error = '';
$success = '';

$medicaments = [];
$result = mysqli_query($conn, "SELECT id_medicament, nom_medicament, prix_vente, quantite_stock FROM medicaments ORDER BY nom_medicament ASC");
if ($result) {
    $medicaments = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_facture'])) {
    $type_facture = trim($_POST['type_facture'] ?? 'Ordonnance Simple');
    $nom_assure = trim($_POST['nom_assure'] ?? '');
    $prenom_assure = trim($_POST['prenom_assure'] ?? '');
    $numero_amo = trim($_POST['numero_amo'] ?? '');
    $telephone_assure = trim($_POST['telephone_assure'] ?? '');
    $nom_prescripteur = trim($_POST['nom_prescripteur'] ?? '');
    $prenom_prescripteur = trim($_POST['prenom_prescripteur'] ?? '');
    $clinique = trim($_POST['clinique'] ?? '');
    $telephone_prescripteur = trim($_POST['telephone_prescripteur'] ?? '');
    $moyen_paiement = trim($_POST['moyen_paiement'] ?? 'Espèce');

    $total_facture = 0.0;
    $montant_amo = 0.0;
    $montant_a_payer = 0.0;
    $details = [];

    $quantites = $_POST['quantite'] ?? [];
    if (!is_array($quantites)) {
        $quantites = [];
    }

    foreach ($quantites as $id_medicament => $qte) {
        $id_medicament = (int) $id_medicament;
        $qte = (int) $qte;
        if ($id_medicament > 0 && $qte > 0) {
            foreach ($medicaments as $med) {
                if ($med['id_medicament'] == $id_medicament) {
                    $amount = $med['prix_vente'] * $qte;
                    $details[] = [
                        'id_medicament' => $id_medicament,
                        'nom_medicament' => $med['nom_medicament'],
                        'prix_unitaire' => (float) $med['prix_vente'],
                        'quantite' => $qte,
                        'montant' => $amount,
                    ];
                    $total_facture += $amount;
                    break;
                }
            }
        }
    }

    if (empty($details)) {
        $error = '❌ Veuillez sélectionner au moins un médicament et indiquer une quantité.';
    } else {
        if (stripos($type_facture, 'AMO') !== false) {
            $montant_amo = round($total_facture * 0.70, 2);
            $montant_a_payer = round($total_facture - $montant_amo, 2);
        } else {
            $montant_amo = 0.0;
            $montant_a_payer = round($total_facture, 2);
        }

        $details_json = mysqli_real_escape_string($conn, json_encode($details, JSON_UNESCAPED_UNICODE));

        $stmt = mysqli_prepare($conn, "INSERT INTO facturations (type_facture, nom_assure, prenom_assure, numero_amo, telephone_assure, nom_prescripteur, prenom_prescripteur, clinique, telephone_prescripteur, moyen_paiement, total_facture, montant_amo, montant_a_payer, details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssssssssssddds', $type_facture, $nom_assure, $prenom_assure, $numero_amo, $telephone_assure, $nom_prescripteur, $prenom_prescripteur, $clinique, $telephone_prescripteur, $moyen_paiement, $total_facture, $montant_amo, $montant_a_payer, $details_json);
            if (mysqli_stmt_execute($stmt)) {
                $success = '✓ Facture enregistrée avec succès.';
            } else {
                $error = '❌ Erreur lors de l’enregistrement : ' . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = '❌ Erreur de préparation de la requête : ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturation - Pharmacie</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        /* RESET & BASE */
        * {
            box-sizing: border-box;
        }
        body {
            background: #f1f8f4;
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* LAYOUT PRINCIPAL */
        .page-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

    

        /* CONTENU DE DROITE (PREND TOUT L'ÉCRAN) */
        .main-content {
            flex-grow: 1;
            width: calc(100% - 260px);
            padding: 30px;
            background: #f1f8f4;
        }

        .page-header {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .page-header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }
        .page-header p {
            color: rgba(255,255,255,0.9);
            margin-top: 6px;
        }

        /* FORMATAGE DES CARTES ET DES GRILLES INFALIBLES */
        .card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 24px;
            margin-bottom: 20px;
            width: 100% !important;
        }
    
        .card h5 {
            color: #198754;
            font-weight: 700;
            border-bottom: 2px solid #d1e7da;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        /* Grille personnalisée sans conflit avec la class .row de style.css */
        .form-grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: minmax(250px, 500px);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
         .form-group action:hover{
            background: #146c43;
            color: white;
         }
        .form-group label {
            font-weight: 600;
            font-size: 14px;
            color: #2f6f4e;
        }

        /* FORM CONTROLS */
        .form-control, .form-select {
            width: 100% !important;
            height: 42px;
            border: 1px solid #b7d8c2;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.15);
            outline: none;
        }

        /* TABLEAU */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 15px;
        }
        .table {
            width: 100%;
            margin-bottom: 0;
        }
        .table thead {
            background: #198754;
            color: white;
        }
        .table tbody tr:hover {
            background: #f1f8f4;
        }
        .table th {
            padding: 12px;
            font-weight: 600;
            border: none;
        }
        .table td {
            padding: 10px 6px;
            vertical-align: middle;
        }

        /* BOUTONS */
        .btn-action {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(25, 135, 84, 0.2);
        }
        .btn-action:hover {
            background: #146c43;
            color: white;
            transform: translateY(-1px);
        }
        .w-max-500 {
            max-width: 500px;
            width: 100%;
        }

        @media (max-width: 768px) {
            .main-content {
                width: 100%;
                padding: 20px 15px;
            }

            .page-header {
                padding: 20px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .form-grid-2,
            .form-grid-3,
            .form-grid-4 {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px 15px;
            }

            .table {
                min-width: 700px;
            }

            .w-max-500 {
                max-width: none;
            }
        }
    </style>
</head>
<body>
<div class="page-layout">
    <!-- BARRE LATÉRALE DE NAVIGATION -->
    <div class="sidebar">
        <div class="logo-section">
            <img src="phar.png" alt="Pharmacie logo" class="sidebar-logo">
            <h4>PHARMACIE</h4>
            <span>DE TOROKOROBOUGOU</span>
        </div>

        <ul class="menu">
            <a href="tableaudebord.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
            <a href="produits.php"><i class="bi bi-capsule"></i> Produits</a>
            <a href="entrees.php"><i class="bi bi-arrow-down"></i> Entrées</a>
            <a href="sorties.php"><i class="bi bi-arrow-up"></i> Sorties</a>
            <a href="inventaire.php"><i class="bi bi-card-checklist"></i> Inventaire</a>
            <a href="fournisseurs.php"><i class="bi bi-people"></i> Fournisseurs</a>
            <a href="facturation.php" class="active"><i class="bi bi-cart"></i> Facturation</a>
            <?php if (is_admin()): ?>
            <a href="utilisateurs.php"><i class="bi bi-person"></i> Utilisateurs</a>
            <?php endif; ?>
        </ul>

        <a href="logout.php" class="btn btn-primary w-80 logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            Déconnexion
        </a>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">
        <div class="page-header">
            <h1><i class="bi bi-receipt"></i> Facturation pharmacie</h1>
            <p class="mb-0 mt-1">Créer une facture et suivre le paiement rapidement.</p>
        </div>

        <!-- TYPE -->
        <form method="POST">
        <div class="card">
            <h5><i class="bi bi-card-list"></i> Type de facturation</h5>
            <div class="form-grid-2">
                <div class="form-group">
                    <select class="form-select" name="type_facture">
                        <option value="Ordonnance Simple">Ordonnance Simple</option>
                        <option value="Ordonnance AMO (70%)">Ordonnance AMO (70%)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- ASSURÉ -->
        <div class="card">
            <h5><i class="bi bi-person-check"></i> Informations assuré</h5>
            <div class="form-grid-4">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" class="form-control" name="nom_assure">
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" class="form-control" name="prenom_assure">
                </div>
                <div class="form-group">
                    <label>N° AMO</label>
                    <input type="text" class="form-control" name="numero_amo">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" class="form-control" name="telephone_assure">
                </div>
            </div>
        </div>

        <!-- PRESCRIPTEUR -->
        <div class="card">
            <h5><i class="bi bi-stethoscope"></i> Informations prescripteur</h5>
            <div class="form-grid-4">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" class="form-control" name="nom_prescripteur">
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" class="form-control" name="prenom_prescripteur">
                </div>
                <div class="form-group">
                    <label>Clinique</label>
                    <input type="text" class="form-control" name="clinique">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" class="form-control" name="telephone_prescripteur">
                </div>
            </div>
        </div>

        <!-- TABLEAU MEDICAMENTS -->
        <div class="card">
            <h5><i class="bi bi-capsule"></i> Liste des médicaments</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 35%;">Médicament</th>
                            <th>Prix unitaire</th>
                            <th>Stock</th>
                            <th>Quantité</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($medicaments as $med): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($med['nom_medicament']); ?></td>
                            <td><?php echo number_format($med['prix_vente'], 2, ',', ' '); ?> FCFA</td>
                            <td><?php echo (int) $med['quantite_stock']; ?></td>
                            <td><input type="number" class="form-control" name="quantite[<?php echo $med['id_medicament']; ?>]" min="0" value="0"></td>
                            <td><input type="text" class="form-control" value="0" readonly></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RÉSUMÉ FACTURE -->
        <div class="card">
            <h5><i class="bi bi-receipt"></i> Résumé de la facture</h5>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>Total facture</label>
                    <input type="text" class="form-control fw-bold" name="total_facture" value="0" readonly style="background-color: #f1f8f4; color: #146c43;">
                </div>
                <div class="form-group">
                    <label>Part AMO (70%)</label>
                    <input type="text" class="form-control fw-bold" name="montant_amo" value="0" readonly style="background-color: #f1f8f4; color: #146c43;">
                </div>
                <div class="form-group">
                    <label>Montant à payer (30%)</label>
                    <input type="text" class="form-control text-success fw-bold" name="montant_a_payer" value="0" readonly style="background-color: #e8f7ee;">
                </div>
            </div>
        </div>

        <!-- PAIEMENT -->
        <div class="card">
            <h5><i class="bi bi-credit-card"></i> Paiement</h5>
            <div class="form-grid-2">
                <div class="form-group mb-3">
                    <label>Moyen de paiement</label>
                    <select class="form-select" name="moyen_paiement">
                        <option value="Espèce">Espèce</option>
                        <option value="Sarali">Sarali</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="valider_facture" class="btn-action w-max-500"><i class="bi bi-check-circle"></i> Valider le paiement</button>
        </div>
        </form>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>