<?php
require_once 'admin_auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID tidak valid');
}

$post_id = (int)$_GET['id'];

/* Ambil file gambar */
$stmt = $conn->prepare("SELECT image_path FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Konten tidak ditemukan');
}

$post = $result->fetch_assoc();
$stmt->close();

/* Hapus file */
$file = "../uploads/" . $post['image_path'];
if (file_exists($file)) {
    unlink($file);
}

/* Hapus data */
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$stmt->close();

redirect('dashboard.php');
