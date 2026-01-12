<?php
require_once 'config.php';
$page_title = "SIDA - Saintek Digital Archive";

/* ================= NOTIFIKASI ================= */
$notif_count = 0;
if (is_logged_in()) {
    $uid = $_SESSION['user_id'];
    $n = mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM notifications 
        WHERE user_id=$uid AND is_read=0
    ");
    $notif_count = mysqli_fetch_assoc($n)['total'];
}

/* ================= FILTER ================= */
$category = isset($_GET['category']) ? clean_input($_GET['category']) : 'all';
$search   = isset($_GET['q']) ? clean_input($_GET['q']) : '';

$where = "WHERE p.status='approved'";

if ($category !== 'all') {
    $where .= " AND p.category='$category'";
}

if (!empty($search)) {
    $where .= " AND (
        p.title LIKE '%$search%' OR
        p.description LIKE '%$search%' OR
        p.tags LIKE '%$search%' OR
        u.username LIKE '%$search%'
    )";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title; ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

<!-- ================= HEADER ================= -->
<header>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php">
                <h1>SIDA<span>SAINTEK</span></h1>
            </a>
        </div>

        <div class="nav-links">
            <?php if (is_logged_in()): ?>

                <a href="notifications.php">
                    Notifikasi
                    <?php if ($notif_count > 0): ?>
                        <span class="notif-badge"><?= $notif_count ?></span>
                    <?php endif; ?>
                </a>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin/dashboard.php">Dashboard</a>
                <?php endif; ?>

                <a href="profile.php">Profil</a>
                <a href="logout.php" class="btn btn-outline">Logout</a>

            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Login</a>
                <a href="register.php" class="btn btn-primary">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<!-- ================= MAIN ================= -->
<main>

<!-- HERO -->
<section class="hero hero-image">
    <div class="hero-content">
        <h2>Saintek Digital Archive</h2>
        <p>
            SIDA (Saintek Digital Archiver) adalah ruang tempat karya mahasiswa Saintek bertahan
            dan bersuara — dari kode aplikasi, riset, hingga arsip akademik.
        </p>

        <?php if (!is_logged_in()): ?>
            <a href="register.php" class="btn btn-primary">Bergabung Sekarang</a>
        <?php endif; ?>
    </div>
</section>

<!-- ================= SEARCH ================= -->
<form method="GET" style="margin:30px auto; max-width:600px;">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="q"
            placeholder="Cari judul, topik, penulis..."
            value="<?= htmlspecialchars($search) ?>"
            class="form-control"
            style="flex:1;"
        >

        <?php if ($category !== 'all'): ?>
            <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i>
        </button>
    </div>
</form>

<!-- ================= CATEGORIES ================= -->
<div class="categories">
    <a href="index.php?category=all" class="category-btn">Semua</a>
    <a href="index.php?category=biology" class="category-btn">Sains Informasi</a>
    <a href="index.php?category=physics" class="category-btn">Lingkungan</a>
    <a href="index.php?category=technology" class="category-btn">Informatika</a>
    <a href="index.php?category=engineering" class="category-btn">Arsitektur</a>
</div>

<!-- ================= POST GRID ================= -->
<div class="post-grid">
<?php
$query = "
SELECT p.*, u.username,
    (SELECT COUNT(*) FROM likes WHERE post_id=p.id) AS like_count,
    (SELECT COUNT(*) FROM comments WHERE post_id=p.id) AS comment_count
FROM posts p
JOIN users u ON p.user_id=u.id
$where
ORDER BY p.created_at DESC
LIMIT 12
";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0):
while ($post = mysqli_fetch_assoc($result)):

    $is_liked = false;
    $is_saved = false;

    if (is_logged_in()) {
        $uid = $_SESSION['user_id'];
        $pid = $post['id'];

        $is_liked = mysqli_num_rows(mysqli_query(
            $conn,
            "SELECT id FROM likes WHERE user_id=$uid AND post_id=$pid"
        )) > 0;

        $is_saved = mysqli_num_rows(mysqli_query(
            $conn,
            "SELECT id FROM saved_posts WHERE user_id=$uid AND post_id=$pid"
        )) > 0;
    }
?>
<div class="post-card">

    <a href="detail.php?id=<?= $post['id']; ?>" class="post-link">
        <img src="uploads/<?= $post['image_path']; ?>" class="post-img">
        <div class="post-content">
            <h3><?= htmlspecialchars($post['title']); ?></h3>
            <div class="post-meta">
                <span><?= htmlspecialchars($post['username']); ?></span>
                <span><?= date('d M Y', strtotime($post['created_at'])); ?></span>
            </div>
        </div>
    </a>

    <div class="post-actions">
        <button class="action-btn like-btn <?= $is_liked ? 'liked' : '' ?>" data-post-id="<?= $post['id']; ?>">
            <i class="<?= $is_liked ? 'fas' : 'far' ?> fa-heart"></i>
            <span><?= $post['like_count']; ?></span>
        </button>

        <span class="action-btn">
            <i class="far fa-comment"></i>
            <?= $post['comment_count']; ?>
        </span>

        <button class="action-btn save-btn <?= $is_saved ? 'saved' : '' ?>" data-post-id="<?= $post['id']; ?>">
            <i class="<?= $is_saved ? 'fas' : 'far' ?> fa-bookmark"></i>
        </button>
    </div>

</div>
<?php endwhile; else: ?>
    <p class="no-content">
        <?php if (!empty($search)): ?>
            Tidak ditemukan hasil untuk "<strong><?= htmlspecialchars($search) ?></strong>"
        <?php else: ?>
            Belum ada konten.
        <?php endif; ?>
    </p>
<?php endif; ?>
</div>

</main>

<!-- ================= UPLOAD ================= -->
<?php if (is_logged_in()): ?>
<a href="upload.php" class="upload-btn">
    <i class="fas fa-plus"></i>
</a>
<?php endif; ?>

<footer style="text-align:center; margin-top:60px;">
    © <?= date('Y'); ?> <strong>SIDA SAINTEK</strong>
</footer>

<script src="./assets/js/interactions.js"></script>
<script src="./assets/js/main.js"></script>
</body>
</html>
