<?php
require_once '../config.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

// pastikan kolom role ada di users (admin / user)
$user_id = $_SESSION['user_id'];

$check = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($check);

if ($user['role'] !== 'admin') {
    die('Mau ngapain lu di sini?');
}
