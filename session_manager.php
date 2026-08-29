<?php
// session_manager.php - Gestion des sessions et authentification

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function get_authenticated_user($conn) {
    if (!is_logged_in()) {
        return null;
    }

    $user_id = (int) $_SESSION['user_id'];
    $query = "SELECT * FROM utilisateurs WHERE id_user = ?";
    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $user;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

function is_admin() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function is_pharmacien() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'pharmacien';
}

function can_add_records() {
    return is_admin() || is_pharmacien();
}

function can_manage_records() {
    return is_admin();
}

function require_admin() {
    if (!is_admin()) {
        header('Location: tableaudebord.php');
        exit();
    }
}

function require_add_permission() {
    if (!can_add_records()) {
        header('Location: tableaudebord.php');
        exit();
    }
}

function require_manage_permission() {
    if (!can_manage_records()) {
        header('Location: tableaudebord.php');
        exit();
    }
}

function set_user_session($user_id, $login, $nom, $role) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['login'] = $login;
    $_SESSION['nom'] = $nom;
    $_SESSION['role'] = $role;
}

function logout_user() {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
