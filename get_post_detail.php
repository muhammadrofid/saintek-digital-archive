<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

$post_id = intval($_GET['id']);
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Query untuk mendapatkan detail post
$query = "SELECT p.*, u.username, u.profile_pic, 
         (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
         (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count,
         (SELECT COUNT(*) FROM downloads WHERE post_id = p.id) as downloads,
         p.views
         FROM posts p 
         JOIN users u ON p.user_id = u.id 
         WHERE p.id = $post_id";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Post tidak ditemukan']);
    exit;
}

$post = mysqli_fetch_assoc($result);

// Cek apakah user sudah like dan save
$is_liked = false;
$is_saved = false;

if ($user_id > 0) {
    $like_query = "SELECT * FROM likes WHERE user_id = $user_id AND post_id = $post_id";
    $like_result = mysqli_query($conn, $like_query);
    $is_liked = mysqli_num_rows($like_result) > 0;
    
    $save_query = "SELECT * FROM saved_posts WHERE user_id = $user_id AND post_id = $post_id";
    $save_result = mysqli_query($conn, $save_query);
    $is_saved = mysqli_num_rows($save_result) > 0;
}

// Update view count
$update_view_query = "UPDATE posts SET views = views + 1 WHERE id = $post_id";
mysqli_query($conn, $update_view_query);

// Add like and save status to post data
$post['is_liked'] = $is_liked;
$post['is_saved'] = $is_saved;

echo json_encode(['success' => true, 'data' => $post]);
?>