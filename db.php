<?php
// db.php - central database connection
$DB_HOST = 'sql306.infinityfree.com';
$DB_USER = 'if0_42773916';
$DB_PASS = 'lalawalett';
$DB_NAME = 'if0_42773916_pharmacie';


mysqli_report(MYSQLI_REPORT_OFF);

$hosts = [$DB_HOST];
$passwords = [$DB_PASS];
$conn = null;
$lastErr = '';
foreach ($hosts as $h) {
    foreach ($passwords as $pw) {
        $try = @mysqli_connect($h, $DB_USER, $pw, $DB_NAME);
        if ($try) {
            $conn = $try;
            $DB_HOST = $h;
            $DB_PASS = $pw;
            break 2;
        }
        $lastErr = mysqli_connect_error();
    }
}

if (!$conn) {
    die('Erreur connexion base: ' . $lastErr);
}

mysqli_set_charset($conn, 'utf8mb4');
