<?php 
include '../koneksi.php'; 
if (!isset($_SESSION['login'])) { header("Location: ../login.php"); exit; }

if (isset($_POST['simpan'])) {
    $user_id = $_SESSION['user_id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_aktivitas']);
    $repetisi = $_POST['repetisi']; // Sudah ganti jadi repetisi
    
    // Pastikan nama kolom di database sudah kamu ubah jadi 'repetisi'
    $query = "INSERT INTO workouts (user_id, nama_aktivitas, repetisi) VALUES ('$user_id', '$nama', '$repetisi')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Aktivitas Berhasil Dicatat!'); window.location='riwayat.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Aktivitas - Workout Home</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<div class="dashboard-container">
    <aside class="sidebar">
        <h1 class="side-logo">WORKOUT <span>HOME</span></h1>
        <nav class="menu">
            <a href="beranda.php"><i class="fas fa-home"></i> Beranda</a>
            <a href="tambah.php" class="active"><i class="fas fa-plus"></i> Tambah Aktivitas</a>
            <a href="riwayat.php"><i class="fas fa-history"></i> Riwayat Aktivitas</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="auth-card">
            <div class="card-header">
                <span class="dots">•••</span>
            </div>
            <form action="" method="POST" class="card-body">
                <label>Jenis Olahraga</label>
                <input type="text" name="nama_aktivitas" placeholder="Contoh: Push Up / Sit Up" required>
                
                <label>Jumlah Repetisi</label>
                <input type="number" name="repetisi" placeholder="Masukkan jumlah (misal: 15)" required>
                
                <button type="submit" name="simpan" class="btn-primary">SIMPAN AKTIVITAS</button>
            </form>
        </div>
        
        <img src="../karakter.png" class="character-img" style="opacity: 0.2; right: 5%;">
    </main>
</div>
</html>