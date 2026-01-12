<?php
require_once 'admin_auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID tidak valid');
}

$post_id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT * FROM posts WHERE id = ?
");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Konten tidak ditemukan');
}

$post = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    $stmt = $conn->prepare("
        UPDATE posts
        SET title = ?, description = ?, category = ?
        WHERE id = ?
    ");
    $stmt->bind_param("sssi", $title, $description, $category, $post_id);
    $stmt->execute();
    $stmt->close();

    redirect('dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Konten</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo"><h1>ADMIN<span>SIDA</span></h1></div>
        <div class="nav-links">
            <a href="dashboard.php">Kembali</a>
        </div>
    </nav>
</header>

<main>
    <h2>Edit Konten</h2>

    <form method="POST" style="background:#fff;padding:25px;border-radius:8px;max-width:700px;">
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" class="form-control"
                   value="<?= htmlspecialchars($post['title']); ?>" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($post['description']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="category" class="form-control"
                   value="<?= htmlspecialchars($post['category']); ?>" required>
        </div>

        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="dashboard.php" class="btn btn-outline">Batal</a>
    </form>
</main>

</body>
</html>
