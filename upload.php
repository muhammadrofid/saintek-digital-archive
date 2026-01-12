<?php
require_once 'config.php';

// Cek apakah user sudah login
if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = "Upload Konten - SIDA";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $category = clean_input($_POST['category']);
    $tags = clean_input($_POST['tags']);
    
    $target_dir = "uploads/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi file gambar / dokumen
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false && $imageFileType !== 'pdf') {
        $error = "File bukan gambar atau PDF.";
        $uploadOk = 0;
    }

    if ($_FILES["image"]["size"] > 5000000) {
        $error = "Ukuran file terlalu besar (maks 5MB).";
        $uploadOk = 0;
    }

    $allowed_formats = ["jpg", "jpeg", "png", "gif", "pdf"];
    if (!in_array($imageFileType, $allowed_formats)) {
        $error = "Hanya file JPG, JPEG, PNG, GIF, dan PDF yang diperbolehkan.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {

            // INSERT POST DENGAN STATUS PENDING
            $query = "
                INSERT INTO posts 
                (user_id, title, description, image_path, category, tags, status) 
                VALUES 
                ($user_id, '$title', '$description', '$file_name', '$category', '$tags', 'pending')
            ";

            if (mysqli_query($conn, $query)) {

                // NOTIFIKASI KE USER
                mysqli_query($conn, "
                    INSERT INTO notifications (user_id, message)
                    VALUES ($user_id, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.')
                ");

                redirect("index.php");
            } else {
                $error = "Terjadi kesalahan database: " . mysqli_error($conn);
            }
        } else {
            $error = "Terjadi kesalahan saat mengupload file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #1abc9c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --radius: 8px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }
        
        header {
            background-color: white;
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo h1 {
            color: var(--primary);
            font-size: 28px;
            font-weight: 700;
        }
        
        .logo span {
            color: var(--accent);
        }
        
        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
        }
        
        .btn {
            padding: 8px 20px;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--accent);
            color: white;
        }
        
        .btn-outline {
            background-color: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
        }
        
        main {
            margin-top: 80px;
            padding: 20px 5%;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .upload-container {
            background-color: white;
            border-radius: var(--radius);
            padding: 40px;
            box-shadow: var(--shadow);
        }
        
        .page-title {
            margin-bottom: 10px;
            color: var(--primary);
            text-align: center;
        }

        .pending-info {
            text-align: center;
            color: #e67e22;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        .alert {
            padding: 12px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: var(--radius);
        }
        
        .file-upload {
            border: 2px dashed #ddd;
            border-radius: var(--radius);
            padding: 30px;
            text-align: center;
            cursor: pointer;
        }
        
        .file-name {
            margin-top: 10px;
            color: var(--accent);
            font-weight: 500;
        }
        
        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <h1>SIDA<span>SAINTEK</span></h1>
        </div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </nav>
</header>

<main>
    <div class="upload-container">
        <h2 class="page-title">Upload Konten Baru</h2>
        <p class="pending-info">
             Konten yang kamu upload akan direview admin sebelum dipublikasikan.
        </p>

        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Konten</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="">Pilih Prodi</option>
                    <option value="biology">Perpustakaan sains informasi</option>
                    <option value="physics">Ilmu Lingkungan</option>
                    <option value="technology">Informatika</option>
                    <option value="engineering">arsitektur</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tags</label>
                <input type="text" name="tags" class="form-control">
            </div>

            <div class="form-group">
                <label>Upload File</label>
                <div class="file-upload" onclick="document.getElementById('image').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Klik untuk upload file</p>
                    <div class="file-name" id="file-name">Belum ada file dipilih</div>
                    <input type="file" id="image" name="image" hidden required onchange="document.getElementById('file-name').innerText=this.files[0].name;">
                </div>
            </div>

            <div class="btn-container">
                <a href="index.php" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
        </form>
    </div>
</main>

</body>
</html>
