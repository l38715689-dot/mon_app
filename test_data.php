<?php
include 'db.php';

// Ajouter les fournisseurs
$fournisseurs = [
    ['nom'=>'Pharma Global', 'adresse'=>'123 Rue du Commerce, Bamako', 'telephone'=>'+223 75 00 00 00', 'email'=>'contact@pharmaglobal.ml'],
    ['nom'=>'Medicaments Mali', 'adresse'=>'45 Avenue de l\'Indépendance, Bamako', 'telephone'=>'+223 76 11 22 33', 'email'=>'info@medicaments-mali.ml'],
    ['nom'=>'Santé Plus Distribution', 'adresse'=>'78 Rue de Koulikoro, Bamako', 'telephone'=>'+223 77 44 55 66', 'email'=>'sales@santeplusdist.ml'],
    ['nom'=>'Labo Pharmaceutique Mali', 'adresse'=>'92 Boulevard de la Paix, Bamako', 'telephone'=>'+223 65 88 99 00', 'email'=>'contact@labopharm.ml'],
    ['nom'=>'Import Medicaments', 'adresse'=>'15 Rue Artisanale, Bamako', 'telephone'=>'+223 78 22 33 44', 'email'=>'import@medimali.ml'],
];

$messages = [];

// Vérifier et ajouter fournisseurs
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM fournisseurs");
if (!$res) {
    $messages[] = "❌ Erreur lors de la vérification des fournisseurs: " . mysqli_error($conn);
} else {
    $row = mysqli_fetch_assoc($res);

    $count_fourni = 0;
    if ($row['c'] == 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO fournisseurs (nom_fournisseur, adresse, telephone, email) VALUES (?, ?, ?, ?)");
        
        foreach ($fournisseurs as $f) {
            mysqli_stmt_bind_param($stmt, 'ssss', $f['nom'], $f['adresse'], $f['telephone'], $f['email']);
            if (mysqli_stmt_execute($stmt)) {
                $count_fourni++;
            }
        }
        mysqli_stmt_close($stmt);
        $messages[] = "✓ $count_fourni fournisseurs ajoutés avec succès!";
    } else {
        $messages[] = "ℹ Les fournisseurs existent déjà (" . $row['c'] . " fournisseurs).";
    }
}

// Ajouter les médicaments de test
$medicaments = [
    ['code'=>'MED001', 'nom'=>'Paracétamol 500mg', 'cat'=>'Analgésique', 'achat'=>1.50, 'vente'=>2.50, 'stock'=>150, 'seuil'=>20, 'date'=>'2026-12-31'],
    ['code'=>'MED002', 'nom'=>'Ibuprofène 200mg', 'cat'=>'Anti-inflammatoire', 'achat'=>2.00, 'vente'=>3.50, 'stock'=>120, 'seuil'=>20, 'date'=>'2027-06-30'],
    ['code'=>'MED003', 'nom'=>'Amoxicilline 500mg', 'cat'=>'Antibiotique', 'achat'=>3.25, 'vente'=>5.75, 'stock'=>80, 'seuil'=>15, 'date'=>'2025-11-15'],
    ['code'=>'MED004', 'nom'=>'Aspirin 100mg', 'cat'=>'Anticoagulant', 'achat'=>1.00, 'vente'=>1.75, 'stock'=>200, 'seuil'=>30, 'date'=>'2027-03-20'],
    ['code'=>'MED005', 'nom'=>'Oméprazole 20mg', 'cat'=>'Anti-acide', 'achat'=>0.85, 'vente'=>1.50, 'stock'=>90, 'seuil'=>15, 'date'=>'2026-08-10'],
    ['code'=>'MED006', 'nom'=>'Métformine 500mg', 'cat'=>'Antidiabétique', 'achat'=>0.60, 'vente'=>1.25, 'stock'=>100, 'seuil'=>20, 'date'=>'2027-01-05'],
    ['code'=>'MED007', 'nom'=>'Vitamine C 250mg', 'cat'=>'Vitamine', 'achat'=>0.30, 'vente'=>0.75, 'stock'=>300, 'seuil'=>50, 'date'=>'2026-10-25'],
    ['code'=>'MED008', 'nom'=>'Sirop contre la toux', 'cat'=>'Sirop', 'achat'=>1.20, 'vente'=>2.00, 'stock'=>75, 'seuil'=>15, 'date'=>'2026-07-14'],
];

// Vérifier et ajouter médicaments
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM medicaments");
if (!$res) {
    $messages[] = "❌ Erreur lors de la vérification des médicaments: " . mysqli_error($conn);
} else {
    $row = mysqli_fetch_assoc($res);

    $count_med = 0;
    if ($row['c'] == 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO medicaments (code, nom_medicament, categorie, prix_achat, prix_vente, quantite_stock, seuil_alerte, date_peremption, id_fournisseur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($medicaments as $med) {
            $fourni_id = ($count_med % 5) + 1; // Associer aléatoirement à un fournisseur
            mysqli_stmt_bind_param($stmt, 'sssddiiis', 
                $med['code'], $med['nom'], $med['cat'], $med['achat'], $med['vente'], 
                $med['stock'], $med['seuil'], $med['date'], $fourni_id
            );
            if (mysqli_stmt_execute($stmt)) {
                $count_med++;
            }
        }
        mysqli_stmt_close($stmt);
        $messages[] = "✓ $count_med médicaments ajoutés avec succès!";
    } else {
        $messages[] = "ℹ Les médicaments existent déjà (" . $row['c'] . " médicaments).";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout Données Test - Pharmacie</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f1f8f4; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); max-width: 900px; }
        .section { margin: 30px 0; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4"><i class="bi bi-database"></i> Données de Test</h2>
    
    <?php foreach($messages as $msg): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $msg; ?>
    </div>
    <?php endforeach; ?>
    
    <div class="section">
        <h4 class="mt-4 mb-3"><i class="bi bi-building"></i> Fournisseurs ajoutés:</h4>
        <table class="table table-striped table-hover">
            <thead class="table-success">
                <tr>
                    <th>Nom Fournisseur</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($fournisseurs as $f): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($f['nom']); ?></strong></td>
                    <td><?php echo htmlspecialchars($f['adresse']); ?></td>
                    <td><?php echo htmlspecialchars($f['telephone']); ?></td>
                    <td><?php echo htmlspecialchars($f['email']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h4 class="mt-4 mb-3"><i class="bi bi-capsule"></i> Médicaments ajoutés:</h4>
        <table class="table table-striped table-hover">
            <thead class="table-success">
                <tr>
                    <th>Code</th>
                    <th>Nom Médicament</th>
                    <th>Catégorie</th>
                    <th>Prix Achat</th>
                    <th>Prix Vente</th>
                    <th>Stock</th>
                    <th>Expiration</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($medicaments as $m): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($m['code']); ?></strong></td>
                    <td><?php echo htmlspecialchars($m['nom']); ?></td>
                    <td><?php echo htmlspecialchars($m['cat']); ?></td>
                    <td><?php echo number_format($m['achat'], 2, ',', ' '); ?></td>
                    <td><?php echo number_format($m['vente'], 2, ',', ' '); ?></td>
                    <td><span class="badge bg-info"><?php echo $m['stock']; ?></span></td>
                    <td><?php echo $m['date']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        <a href="fournisseurs.php" class="btn btn-success"><i class="bi bi-people"></i> Voir les fournisseurs</a>
        <a href="medicaments.php" class="btn btn-primary"><i class="bi bi-capsule"></i> Voir les médicaments</a>
        <a href="tableaudebord.php" class="btn btn-secondary"><i class="bi bi-house"></i> Tableau de bord</a>
    </div>
</div>
</body>
</html>
