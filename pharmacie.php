<?php
// connexion.php

session_start();
include 'db.php';

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$code = $_POST['code'];

$sql = "SELECT * FROM utilisateurs
WHERE nom='$nom'
AND prenom='$prenom'
AND code_pharmacien='$code'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    $_SESSION['nom'] = $nom;
    $_SESSION['prenom'] = $prenom;

    header("Location: dashboard.php");

}else{

    echo "
    <script>
    alert('Informations incorrectes');
    window.location='login.html';
    </script>
    ";

}
?>