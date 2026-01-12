<?php
require_once 'config.php';

// Cek apakah user sudah login
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit();
}

// Cek apakah request POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $post_id = intval($_POST['post_id']);
    
    // Cek apakah post sudah disimpan
    $check_query = "SELECT * FROM saved_posts WHERE user_id = $user_id AND post_id = $post_id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Jika sudah disimpan, hapus dari saved
        $delete_query = "DELETE FROM saved_posts WHERE user_id = $user_id AND post_id = $post_id";
        mysqli_query($conn, $delete_query);
        $action = 'unsaved';
    } else {
        // Jika belum disimpan, tambahkan ke saved
        $insert_query = "INSERT INTO saved_posts (user_id, post_id) VALUES ($user_id, $post_id)";
        mysqli_query($conn, $insert_query);
        $action = 'saved';
    }
    
    echo json_encode([
        'success' => true,
        'action' => $action
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>