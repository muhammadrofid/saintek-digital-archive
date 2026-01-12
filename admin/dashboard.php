<?php
require_once 'admin_auth.php';

$page_title = "Dashboard Admin - SIDA";

/* =====================
   STATISTIK
===================== */
$total_users = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM users"))['total'];

$total_posts = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM posts"))['total'];

$pending_posts = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM posts WHERE status='pending'"))['total'];

$approved_posts = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM posts WHERE status='approved'"))['total'];

/* =====================
   POST PENDING
===================== */
$pending = mysqli_query($conn, "
    SELECT p.*, u.username
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.status='pending'
    ORDER BY p.created_at DESC
");

/* =====================
   POST APPROVED
===================== */
$approved = mysqli_query($conn, "
    SELECT p.*, u.username
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.status='approved'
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
            <a href="../index.php">Website</a>
            <a href="../logout.php" class="btn btn-outline">Logout</a>
        </div>
    </nav>
</header>

<main>

<h2> Dashboard Admin</h2>

<!-- =====================
     STAT
===================== -->
<div class="insight-grid">
    <div class="insight-card">
        <i class="fas fa-users"></i>
        <h3><?= $total_users ?></h3>
        <small>Total User</small>
    </div>
    <div class="insight-card">
        <i class="fas fa-file-alt"></i>
        <h3><?= $total_posts ?></h3>
        <small>Total Konten</small>
    </div>
    <div class="insight-card">
        <i class="fas fa-clock"></i>
        <h3><?= $pending_posts ?></h3>
        <small>Menunggu</small>
    </div>
    <div class="insight-card">
        <i class="fas fa-check-circle"></i>
        <h3><?= $approved_posts ?></h3>
        <small>Disetujui</small>
    </div>
</div>

<!-- =====================
     PENDING
===================== -->
<h2 style="margin:40px 0 20px;">Menunggu Persetujuan</h2>

<?php if (mysqli_num_rows($pending) == 0): ?>
    <div class="no-content">Tidak ada konten yang menunggu persetujuan</div>
<?php else: ?>
<div class="post-grid">
<?php while ($p = mysqli_fetch_assoc($pending)): ?>
    <div class="post-card">
        <img src="../uploads/<?= htmlspecialchars($p['image_path']) ?>" class="post-img">
        <div class="post-content">
            <h3 class="post-title"><?= htmlspecialchars($p['title']) ?></h3>
            <small>👤 <?= htmlspecialchars($p['username']) ?></small>

            <div style="margin-top:15px; display:flex; gap:10px; flex-wrap:wrap;">
                <a href="../detail.php?id=<?= $p['id'] ?>" class="btn btn-outline">
                    <i class="fas fa-eye"></i> Lihat
                </a>
                <a href="approve_post.php?id=<?= $p['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-check"></i> Setujui
                </a>
                <a href="reject_post.php?id=<?= $p['id'] ?>"
                     onclick="return confirm('Apakah Anda yakin ingin MENOLAK konten ini?')"
                     class="btn btn-outline">
                  <i class="fas fa-times"></i> Tolak
                </a>

            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>
<?php endif; ?>

<!-- =====================
     APPROVED (CRUD)
===================== -->
<h2 style="margin:50px 0 20px;">Konten Yang Sudah DI Upload</h2>

<?php if (mysqli_num_rows($approved) == 0): ?>
    <div class="no-content">Belum ada konten disetujui</div>
<?php else: ?>
<div class="post-grid">
<?php while ($a = mysqli_fetch_assoc($approved)): ?>
    <div class="post-card">
        <img src="../uploads/<?= htmlspecialchars($a['image_path']) ?>" class="post-img">
        <div class="post-content">
            <h3 class="post-title"><?= htmlspecialchars($a['title']) ?></h3>
            <small>
                👤 <?= htmlspecialchars($a['username']) ?><br>
                📅 <?= date('d M Y', strtotime($a['created_at'])) ?>
            </small>

            <!-- CRUD -->
            <div style="margin-top:15px; display:flex; gap:10px; flex-wrap:wrap;">
                <a href="../detail.php?id=<?= $a['id'] ?>" class="btn btn-outline">
                    <i class="fas fa-eye"></i> Lihat
                </a>

                <a href="edit_post.php?id=<?= $a['id'] ?>" class="btn btn-outline">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <a href="delete_post.php?id=<?= $a['id'] ?>"
                   onclick="return confirm('Hapus konten ini?')"
                   class="btn btn-outline">
                    <i class="fas fa-trash"></i> Hapus
                </a>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>
<?php endif; ?>

</main>

<footer>
    <div class="footer-logo">ADMIN SIDA</div>
    <div class="copyright">
        © <?= date('Y') ?> SIDA SAINTEK
    </div>
</footer>

</body>
</html>
