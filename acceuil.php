<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Gestion de Stock</title>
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

            <a href="tableaudebord.php" class="active">
                <i class="bi bi-speedometer2"></i>
                Tableau de bord
            </a>
            <a href="produits.php"><i class="bi bi-capsule"></i> Produits</a>
            <a href="entrees.php"><i class="bi bi-arrow-down"></i> Entrées</a>
            <a href="sorties.php"><i class="bi bi-arrow-up"></i> Sorties</a>
            <a href="inventaire.php"><i class="bi bi-card-checklist"></i> Inventaire</a>
            <a href="fournisseurs.php"><i class="bi bi-people"></i> Fournisseurs</a>

            <a href="facturation.php"><i class="bi bi-cart"></i> Facturation</a>
            <a href="statistiques.php"><i class="bi bi-graph-up"></i> Statistiques</a>
            <a href="utilisateurs.php"><i class="bi bi-person"></i> Utilisateurs</a>

        </ul>

        <a href="logout.php" class="btn btn-primary w-100 logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            Déconnexion
        </a>

    </div>
    <div class="main">
        <h1>Bienvenue dans l’application de gestion de stock</h1>
        <p>Sélectionnez une rubrique dans le menu.</p>
    </div>
</div>
</body>
</html>
