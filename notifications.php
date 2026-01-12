<?php
require_once 'config.php';

/* =====================
   CEK LOGIN
===================== */
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = "Notifikasi - SIDA";
$user_id = $_SESSION['user_id'];

/* =====================
   AMBIL NOTIFIKASI USER
===================== */
$query = "
    SELECT *
    FROM notifications
    WHERE user_id = $user_id
    ORDER BY created_at DESC
";
$result = mysqli_query($conn, $query);

/* =====================
   TANDAI SEMUA SUDAH DIBACA
===================== */
mysqli_query(
    $conn,
    "UPDATE notifications SET is_read = 1 WHERE user_id = $user_id"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title; ?></title>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- =====================
     HEADER
===================== -->
<header>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php">
            <h1>SIDA<span>SAINTEK</span></h1>
            </a>
        </div>
    </nav>
</header>

<!-- =====================
     MAIN CONTENT
===================== -->
<main>
    <h2 style="margin-bottom:20px;">Notifikasi</h2>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <div class="no-content">
            Tidak ada notifikasi
        </div>
    <?php else: ?>
        <div style="background:#fff; border-radius:8px; box-shadow:var(--shadow); overflow:hidden;">

            <?php while ($notif = mysqli_fetch_assoc($result)): ?>

                <?php
                // AMAN DARI NULL
                $link = !empty($notif['link']) ? $notif['link'] : '#';
                ?>

                <a href="<?= htmlspecialchars($link); ?>"
                   style="display:block; padding:15px 20px; border-bottom:1px solid #eee; text-decoration:none; color:inherit;">

                    <div style="display:flex; justify-content:space-between; align-items:center; gap:15px;">
                        <div>
                            <p style="margin-bottom:6px;">
                                <?= htmlspecialchars($notif['message']); ?>
                            </p>
                            <small style="color:#888;">
                                <i class="far fa-clock"></i>
                                <?= date('d M Y H:i', strtotime($notif['created_at'])); ?>
                            </small>
                        </div>

                        <?php if ($notif['is_read'] == 0): ?>
                            <span class="notif-badge">!</span>
                        <?php endif; ?>
                    </div>
                </a>

            <?php endwhile; ?>

        </div>
    <?php endif; ?>
</main>


</body>
</html>
