<?php
require_once 'admin_auth.php';

$page_title = "Admin Dashboard - SIDA";

// Ambil post pending
$posts = mysqli_query($conn, "
    SELECT p.*, u.username
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.status = 'pending'
    ORDER BY p.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <h1>ADMIN<span>SIDA</span></h1>
        </div>
        <div class="nav-links">
            <a href="../index.php">Lihat Website</a>
            <a href="../logout.php" class="btn btn-outline">Logout</a>
        </div>
    </nav>
</header>

<main>
    <h2 style="margin-bottom:20px;">📄 Konten Menunggu Persetujuan</h2>

    <?php if (mysqli_num_rows($posts) == 0): ?>
        <div class="no-content">Tidak ada konten pending</div>
    <?php else: ?>
        <div class="post-grid">
            <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                <div class="post-card">
                    <img src="../uploads/<?= $post['image_path']; ?>" class="post-img">

                    <div class="post-content">
                        <h3 class="post-title"><?= htmlspecialchars($post['title']); ?></h3>
                        <p class="post-description">
                            <?= htmlspecialchars(substr($post['description'], 0, 80)); ?>...
                        </p>

                        <small>
                            👤 <?= htmlspecialchars($post['username']); ?><br>
                            📅 <?= date('d M Y', strtotime($post['created_at'])); ?>
                        </small>

                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <a href="approve_post.php?id=<?= $post['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-check"></i> Approve
                            </a>
                            <a href="reject_post.php?id=<?= $post['id']; ?>" class="btn btn-outline">
                                <i class="fas fa-times"></i> Reject
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
