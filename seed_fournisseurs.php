<?php
// seed_fournisseurs.php
// Inserts sample fournisseurs if table is empty. Run after DB initialization.
$mysqli = new mysqli('localhost','root','', 'pharmacie');
if ($mysqli->connect_errno) { die('Connect error: '.$mysqli->connect_error); }

$res = $mysqli->query("SELECT COUNT(*) as c FROM fournisseurs");
$row = $res->fetch_assoc();
if ($row['c'] > 0) {
    echo "Table fournisseurs already contains data.\n";
    exit;
}

$fournisseurs = [
    ['nom'=>'Pharma Global', 'adresse'=>'123 Rue du Commerce, Bamako', 'telephone'=>'+223 75 00 00 00', 'email'=>'contact@pharmaglobal.ml'],
    ['nom'=>'Medicaments Mali', 'adresse'=>'45 Avenue de l\'Indépendance, Bamako', 'telephone'=>'+223 76 11 22 33', 'email'=>'info@medicaments-mali.ml'],
    ['nom'=>'Santé Plus Distribution', 'adresse'=>'78 Rue de Koulikoro, Bamako', 'telephone'=>'+223 77 44 55 66', 'email'=>'sales@santeplusdist.ml'],
    ['nom'=>'Labo Pharmaceutique Mali', 'adresse'=>'92 Boulevard de la Paix, Bamako', 'telephone'=>'+223 65 88 99 00', 'email'=>'contact@labopharm.ml'],
    ['nom'=>'Import Medicaments', 'adresse'=>'15 Rue Artisanale, Bamako', 'telephone'=>'+223 78 22 33 44', 'email'=>'import@medimali.ml'],
];

$stmt = $mysqli->prepare("INSERT INTO fournisseurs (nom_fournisseur, adresse, telephone, email) VALUES (?, ?, ?, ?)");
foreach ($fournisseurs as $f) {
    $stmt->bind_param('ssss', $f['nom'], $f['adresse'], $f['telephone'], $f['email']);
    $stmt->execute();
}
$stmt->close();
$mysqli->close();

echo "✓ " . count($fournisseurs) . " fournisseurs ajoutés avec succès!\n";
?>
