<?php
require_once 'admin_auth.php';

$post_id = (int)$_GET['id'];

// Ambil data post
$post = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM posts WHERE id = $post_id")
);

// Approve
mysqli_query($conn, "
    UPDATE posts
    SET status = 'approved'
    WHERE id = $post_id
");


redirect('dashboard.php');
