<?php
// seed_medicaments.php
// Inserts sample medicaments if table is empty. Run after DB initialization.
$mysqli = new mysqli('localhost','root','', 'pharmacie');
if ($mysqli->connect_errno) { die('Connect error: '.$mysqli->connect_error); }

$res = $mysqli->query("SELECT COUNT(*) as c FROM medicaments");
$row = $res->fetch_assoc();
if ($row['c'] > 0) {
    echo "Table medicaments already contains data.\n";
    exit;
}

$items = [
    ['code'=>'MED1','nom'=>'Paracétamol 500mg','prix'=>1.50,'stock'=>120,'date_peremption'=>'2026-12-31'],
    ['code'=>'MED2','nom'=>'Ibuprofène 200mg','prix'=>2.00,'stock'=>80,'date_peremption'=>'2027-06-30'],
    ['code'=>'MED3','nom'=>'Amoxicilline 500mg','prix'=>3.25,'stock'=>40,'date_peremption'=>'2025-11-15'],
];

$stmt = $mysqli->prepare("INSERT INTO medicaments (code, nom, prix, stock, date_peremption) VALUES (?, ?, ?, ?, ?)");
foreach ($items as $it) {
    $stmt->bind_param('ssdiss', $it['code'], $it['nom'], $it['prix'], $it['stock'], $it['date_peremption']);
    $stmt->execute();
}
$stmt->close();
$mysqli->close();

echo "Seed completed.\n";
