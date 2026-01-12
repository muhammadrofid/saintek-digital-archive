<?php
require_once 'config.php';

// Cek apakah user sudah login
if (!is_logged_in()) {
    redirect('login.php');
}

// Cek apakah request POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $post_id = intval($_POST['post_id']);
    $comment = clean_input($_POST['comment']);
    
    // Simpan komentar ke database
    $query = "INSERT INTO comments (user_id, post_id, comment) VALUES ($user_id, $post_id, '$comment')";
    
    if (mysqli_query($conn, $query)) {
        // Redirect kembali ke halaman sebelumnya
        if (isset($_SERVER['HTTP_REFERER'])) {
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            redirect('index.php');
        }
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($conn);
    }
} else {
    redirect('index.php');
}
?>