<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$post_id = (int) $_GET['id'];

// Query detail post
$query = "
    SELECT p.*, u.username, u.profile_pic,
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS like_count,
    (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comment_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = $post_id
    LIMIT 1
";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<p style='text-align:center;margin-top:50px'>Post tidak ditemukan</p>";
    exit;
}

$post = mysqli_fetch_assoc($result);

// Cek like & save
$is_liked = false;
$is_saved = false;

if (is_logged_in()) {
    $user_id = $_SESSION['user_id'];

    $like = mysqli_query($conn, "SELECT id FROM likes WHERE user_id=$user_id AND post_id=$post_id");
    $save = mysqli_query($conn, "SELECT id FROM saved_posts WHERE user_id=$user_id AND post_id=$post_id");

    $is_liked = mysqli_num_rows($like) > 0;
    $is_saved = mysqli_num_rows($save) > 0;
}

$page_title = $post['title'] . " - SIDA";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- Header -->
<header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="index.php" class="text-2xl font-bold hover:opacity-80 transition">
            SIDA<span class="text-blue-600">SAINTEK</span>
        </a>

        <a href="index.php" class="text-blue-600 hover:underline">Kembali</a>
    </div>
</header>


<!-- Content -->
<main class="max-w-4xl mx-auto px-4 py-8">

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <img src="uploads/<?= $post['image_path'] ?>" class="w-full h-80 object-cover">

        <div class="p-6">
            <h2 class="text-3xl font-bold mb-3"><?= htmlspecialchars($post['title']) ?></h2>

            <div class="flex items-center text-sm text-gray-500 mb-4 gap-4">
                <span><i class="fa-regular fa-user"></i> <?= $post['username'] ?></span>
                <span><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($post['created_at'])) ?></span>
                <span class="capitalize"><i class="fa-solid fa-tag"></i> <?= $post['category'] ?></span>
            </div>

            <p class="text-gray-700 leading-relaxed mb-6">
                <?= nl2br(htmlspecialchars($post['description'])) ?>
            </p>

            <!-- Actions -->
            <div class="flex gap-6 items-center border-t pt-4">
                <button class="like-btn flex items-center gap-2 <?= $is_liked ? 'text-red-500' : '' ?>" data-post-id="<?= $post_id ?>">
                    <i class="<?= $is_liked ? 'fas' : 'far' ?> fa-heart"></i>
                    <span><?= $post['like_count'] ?></span>
                </button>

                <span class="flex items-center gap-2 text-gray-600">
                    <i class="far fa-comment"></i>
                    <?= $post['comment_count'] ?> Komentar
                </span>

                <?php if (is_logged_in()): ?>
                <button class="save-btn <?= $is_saved ? 'text-blue-600' : '' ?>" data-post-id="<?= $post_id ?>">
                    <i class="<?= $is_saved ? 'fas' : 'far' ?> fa-bookmark"></i>
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Comment Section -->
    <div class="bg-white mt-6 rounded-xl shadow p-6">
        <h3 class="text-xl font-semibold mb-4">Komentar</h3>

        <?php if (is_logged_in()): ?>
        <form action="add_comment.php" method="POST" class="mb-6">
            <input type="hidden" name="post_id" value="<?= $post_id ?>">
            <textarea name="comment" required class="w-full border rounded-lg p-3" placeholder="Tulis komentar..."></textarea>
            <button class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg">Kirim</button>
        </form>
        <?php else: ?>
            <p class="text-gray-500">Login untuk menulis komentar.</p>
        <?php endif; ?>

        <?php
        $comments = mysqli_query($conn, "
            SELECT c.*, u.username 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.post_id = $post_id 
            ORDER BY c.created_at DESC
        ");

        while ($c = mysqli_fetch_assoc($comments)):
        ?>
            <div class="border-b py-3">
                <p class="font-semibold"><?= $c['username'] ?></p>
                <p class="text-gray-700"><?= htmlspecialchars($c['comment']) ?></p>
                <small class="text-gray-400"><?= date('d M Y H:i', strtotime($c['created_at'])) ?></small>
            </div>
        <?php endwhile; ?>
    </div>

</main>
<script>
    window.isLoggedIn = <?= is_logged_in() ? 'true' : 'false' ?>;
</script>

<!-- JS -->
<script src="./assets/js/interactions.js"></script>
<script src="./assets/js/main.js"></script>
<script src="./assets/js/modal.js"></script>

</body>
</html>
