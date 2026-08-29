<?php
include_once 'db.php';
include_once 'session_manager.php';

require_login();
require_admin();

$error = '';
$success = '';
$nom = '';
$code = '';
$categorie = '';
$prix_achat = '';
$prix_vente = '';
$quantite_stock = '';
$seuil_alerte = '';
$date_peremption = '';
$id_fournisseur = '';

$suppliers = [];
$res = mysqli_query($conn, "SELECT id_fournisseur, nom_fournisseur FROM fournisseurs ORDER BY nom_fournisseur ASC");
if ($res) {
    $suppliers = mysqli_fetch_all($res, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_medicament'])) {
    $code = trim($_POST['code'] ?? '');
    $nom = trim($_POST['nom_medicament'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $prix_achat = trim($_POST['prix_achat'] ?? '');
    $prix_vente = trim($_POST['prix_vente'] ?? '');
    $quantite_stock = trim($_POST['quantite_stock'] ?? '');
    $seuil_alerte = trim($_POST['seuil_alerte'] ?? '');
    $date_peremption = trim($_POST['date_peremption'] ?? '');
    $id_fournisseur = (int) ($_POST['id_fournisseur'] ?? 0);

    if (empty($code) || empty($nom) || empty($prix_achat) || empty($prix_vente) || empty($quantite_stock) || empty($date_peremption) || $id_fournisseur <= 0) {
        $error = '❌ Veuillez remplir tous les champs obligatoires et choisir un fournisseur.';
    } elseif (!is_numeric($prix_achat) || !is_numeric($prix_vente) || !ctype_digit($quantite_stock) || !ctype_digit($seuil_alerte)) {
        $error = '❌ Vérifiez les valeurs numériques pour les prix, le stock et le seuil.';
    } else {
        $query = "INSERT INTO medicaments (code, nom_medicament, categorie, prix_achat, prix_vente, quantite_stock, seuil_alerte, date_peremption, id_fournisseur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssddiiisi', $code, $nom, $categorie, $prix_achat, $prix_vente, $quantite_stock, $seuil_alerte, $date_peremption, $id_fournisseur);
            if (mysqli_stmt_execute($stmt)) {
                $success = '✓ Médicament ajouté avec succès.';
                $code = $nom = $categorie = $prix_achat = $prix_vente = $quantite_stock = $seuil_alerte = $date_peremption = '';
                $id_fournisseur = '';
            } else {
                $error = '❌ Erreur lors de l’ajout : ' . mysqli_error($conn);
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
    <title>Ajouter Médicament - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .form-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-card h1 { margin-bottom: 20px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; }
        .form-group input, .form-group select { width: 100%; padding: 12px 14px; border: 1px solid #b7d8c2; border-radius: 8px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #198754; box-shadow: 0 0 0 4px rgba(25,135,84,0.15); }
        .btn-submit { background: #198754; color: white; padding: 12px 20px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        .btn-submit:hover { opacity: 0.95; }
        .alert { margin-bottom: 20px; }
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
            <a href="tableaudebord.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
            <a href="produits.php"><i class="bi bi-capsule"></i> Produits</a>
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
        <div class="form-card">
            <h1>Ajouter un médicament</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="code">Code</label>
                    <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($code); ?>" required>
                </div>
                <div class="form-group">
                    <label for="nom_medicament">Nom du médicament</label>
                    <input type="text" id="nom_medicament" name="nom_medicament" value="<?php echo htmlspecialchars($nom); ?>" required>
                </div>
                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <input type="text" id="categorie" name="categorie" value="<?php echo htmlspecialchars($categorie); ?>">
                </div>
                <div class="form-group">
                    <label for="prix_achat">Prix achat</label>
                    <input type="text" id="prix_achat" name="prix_achat" value="<?php echo htmlspecialchars($prix_achat); ?>" required>
                </div>
                <div class="form-group">
                    <label for="prix_vente">Prix vente</label>
                    <input type="text" id="prix_vente" name="prix_vente" value="<?php echo htmlspecialchars($prix_vente); ?>" required>
                </div>
                <div class="form-group">
                    <label for="quantite_stock">Quantité en stock</label>
                    <input type="number" id="quantite_stock" name="quantite_stock" value="<?php echo htmlspecialchars($quantite_stock); ?>" required>
                </div>
                <div class="form-group">
                    <label for="seuil_alerte">Seuil d'alerte</label>
                    <input type="number" id="seuil_alerte" name="seuil_alerte" value="<?php echo htmlspecialchars($seuil_alerte); ?>">
                </div>
                <div class="form-group">
                    <label for="date_peremption">Date de péremption</label>
                    <input type="date" id="date_peremption" name="date_peremption" value="<?php echo htmlspecialchars($date_peremption); ?>" required>
                </div>
                <div class="form-group">
                    <label for="id_fournisseur">Fournisseur</label>
                    <select id="id_fournisseur" name="id_fournisseur" required>
                        <option value="">-- Choisissez un fournisseur --</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?php echo htmlspecialchars($supplier['id_fournisseur']); ?>" <?php echo $supplier['id_fournisseur'] == $id_fournisseur ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($supplier['nom_fournisseur']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="ajouter_medicament" class="btn-submit">Ajouter le médicament</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
