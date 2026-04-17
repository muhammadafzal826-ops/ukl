<?php 
include '../koneksi.php';

if (!isset($_SESSION['login'])) { 
    header("Location: ../login.php"); 
    exit; 
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$u = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda - Workout Home</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h1 class="side-logo">WORKOUT <span>HOME</span></h1>
            <nav class="menu">
                <a href="beranda.php" class="active"><i class="fas fa-home"></i> Beranda</a>
                <a href="tambah.php"><i class="fas fa-plus"></i> Tambah Aktivitas</a>
                <a href="riwayat.php"><i class="fas fa-history"></i> Riwayat Aktivitas</a>
                <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <img src="karakter.png" alt="Character" class="character-img">

            <div class="system-alert">
                <div class="alert-header">
                    <span class="dots">•••</span>
                    <span class="alert-title">PERINGATAN SISTEM</span>
                </div>
                <div class="alert-body">
                    <div class="audio-wave">
                        <span></span><span></span><span></span><span></span><span></span>
                    </div>
                    <h3>Halo, <?= strtoupper($u['username']); ?>!</h3>
                    <p>"Sepertinya anda memiliki potensi. Mulailah Untuk Berolahraga hari ini!"</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
