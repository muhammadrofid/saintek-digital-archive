<?php
require_once 'config.php';


// Cek apakah request POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $post_id = intval($_POST['post_id']);
    
    // Cek apakah post sudah di-like
    $check_query = "SELECT * FROM likes WHERE user_id = $user_id AND post_id = $post_id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Jika sudah di-like, hapus like
        $delete_query = "DELETE FROM likes WHERE user_id = $user_id AND post_id = $post_id";
        mysqli_query($conn, $delete_query);
        $action = 'unliked';
    } else {
        // Jika belum di-like, tambahkan like
        $insert_query = "INSERT INTO likes (user_id, post_id) VALUES ($user_id, $post_id)";
        mysqli_query($conn, $insert_query);
        $action = 'liked';
    }
    
    // Hitung jumlah like baru
    $count_query = "SELECT COUNT(*) as like_count FROM likes WHERE post_id = $post_id";
    $count_result = mysqli_query($conn, $count_query);
    $count_data = mysqli_fetch_assoc($count_result);
    $like_count = $count_data['like_count'];
    
    echo json_encode([
        'success' => true,
        'action' => $action,
        'like_count' => $like_count
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>