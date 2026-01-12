<?php
require_once 'config.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* =====================
   USER DATA
===================== */
$user = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT username, email, profile_pic
    FROM users
    WHERE id = $user_id
"));

/* =====================
   INSIGHT
===================== */
$total_posts = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM posts WHERE user_id=$user_id"
))[0];

$total_likes = mysqli_fetch_row(mysqli_query($conn, "
    SELECT COUNT(*) FROM likes l
    JOIN posts p ON l.post_id=p.id
    WHERE p.user_id=$user_id
"))[0];

$total_comments = mysqli_fetch_row(mysqli_query($conn, "
    SELECT COUNT(*) FROM comments c
    JOIN posts p ON c.post_id=p.id
    WHERE p.user_id=$user_id
"))[0];

$total_saved = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM saved_posts WHERE user_id=$user_id"
))[0];

/* =====================
   UPDATE PROFILE
===================== */
if (isset($_POST['update_profile'])) {
    $username = clean_input($_POST['username']);
    mysqli_query($conn, "UPDATE users SET username='$username' WHERE id=$user_id");
    header("Location: profile.php");
    exit;
}

/* =====================
   USER POSTS
===================== */
$posts = mysqli_query($conn, "
    SELECT p.*,
        (SELECT COUNT(*) FROM likes WHERE post_id=p.id) AS like_count,
        (SELECT COUNT(*) FROM comments WHERE post_id=p.id) AS comment_count
    FROM posts p
    WHERE p.user_id=$user_id
    ORDER BY created_at DESC
");

/* =====================
   SAVED POSTS
===================== */
$saved_posts = mysqli_query($conn, "
    SELECT p.*,
        (SELECT COUNT(*) FROM likes WHERE post_id=p.id) AS like_count,
        (SELECT COUNT(*) FROM comments WHERE post_id=p.id) AS comment_count
    FROM saved_posts s
    JOIN posts p ON s.post_id = p.id
    WHERE s.user_id = $user_id
    ORDER BY s.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - SIDA</title>

    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<header class="navbar">
        <div class="logo">
            <h1>SIDA<span>SAINTEK</span></h1>
        </div>
    <a href="index.php" class="btn btn-outline">Beranda</a>
</header>

<main class="profile-container">

    <!-- =====================
         PROFILE CARD
    ===================== -->
    <div class="profile-card">
        <img src="<?= $user['profile_pic']
            ? 'uploads/'.$user['profile_pic']
            : 'https://ui-avatars.com/api/?name='.$user['username'] ?>"
            class="profile-avatar">

        <h2><?= htmlspecialchars($user['username']) ?></h2>
        <p><?= htmlspecialchars($user['email']) ?></p>

        <form method="POST" class="profile-form">
            <label>Edit Nama</label>
            <input type="text" name="username"
                   value="<?= htmlspecialchars($user['username']) ?>" required>
            <button type="submit" name="update_profile" class="btn btn-primary">
                Simpan
            </button>
        </form>
    </div>

    <!-- =====================
         INSIGHT
    ===================== -->
    <div class="insight-grid">
        <div class="insight-card">
            <i class="fas fa-file-alt"></i>
            <h3><?= $total_posts ?></h3>
            <p>Post</p>
        </div>
        <div class="insight-card">
            <i class="fas fa-heart"></i>
            <h3><?= $total_likes ?></h3>
            <p>Like</p>
        </div>
        <div class="insight-card">
            <i class="fas fa-comment"></i>
            <h3><?= $total_comments ?></h3>
            <p>Komentar</p>
        </div>
        <div class="insight-card">
            <i class="fas fa-bookmark"></i>
            <h3><?= $total_saved ?></h3>
            <p>Disimpan</p>
        </div>
    </div>

    <!-- =====================
         USER POSTS
    ===================== -->
    <section class="profile-posts">
        <h3>Postingan Saya</h3>

        <?php if (mysqli_num_rows($posts) == 0): ?>
            <div class="no-content">Belum ada postingan</div>
        <?php else: ?>
        <div class="post-grid">
            <?php while ($p = mysqli_fetch_assoc($posts)): ?>
                <a href="detail.php?id=<?= $p['id'] ?>" class="post-card">
                    <img src="uploads/<?= $p['image_path'] ?>" class="post-img">
                    <div class="post-content">
                        <h4><?= htmlspecialchars($p['title']) ?></h4>
                        <div class="post-meta">
                            <span><i class="far fa-heart"></i> <?= $p['like_count'] ?></span>
                            <span><i class="far fa-comment"></i> <?= $p['comment_count'] ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- =====================
         SAVED POSTS
    ===================== -->
    <section class="profile-posts">
        <h3>📌 Konten Disimpan</h3>

        <?php if (mysqli_num_rows($saved_posts) == 0): ?>
            <div class="no-content">Belum ada konten disimpan</div>
        <?php else: ?>
        <div class="post-grid">
            <?php while ($s = mysqli_fetch_assoc($saved_posts)): ?>
                <a href="detail.php?id=<?= $s['id'] ?>" class="post-card">
                    <img src="uploads/<?= $s['image_path'] ?>" class="post-img">
                    <div class="post-content">
                        <h4><?= htmlspecialchars($s['title']) ?></h4>
                        <div class="post-meta">
                            <span><i class="far fa-heart"></i> <?= $s['like_count'] ?></span>
                            <span><i class="far fa-comment"></i> <?= $s['comment_count'] ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </section>

</main>

</body>
</html>
