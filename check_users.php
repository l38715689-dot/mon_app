<?php
include 'db.php';
$res = mysqli_query($conn, 'SELECT id_user, nom, login, mot_de_passe FROM utilisateurs');
if (!$res) {
    echo 'ERR';
    exit(1);
}
while ($row = mysqli_fetch_assoc($res)) {
    echo $row['id_user'] . '|' . $row['login'] . '|' . $row['mot_de_passe'] . PHP_EOL;
}
?>
