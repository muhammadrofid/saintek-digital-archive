<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_GET['post_id']) || !is_numeric($_GET['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID tidak valid']);
    exit;
}

$post_id = intval($_GET['post_id']);

// Query untuk mendapatkan komentar
$query = "SELECT c.*, u.username, u.profile_pic 
          FROM comments c 
          JOIN users u ON c.user_id = u.id 
          WHERE c.post_id = $post_id 
          ORDER BY c.created_at DESC";

$result = mysqli_query($conn, $query);

$comments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $comments[] = $row;
}

echo json_encode(['success' => true, 'comments' => $comments]);
?>