<?php 
// 1. Memulai session agar bisa membaca data user yang login
session_start();
include '../koneksi.php'; 

// Cek apakah user sudah login atau belum
if (!isset($_SESSION['login'])) { 
    header("Location: ../login.php"); 
    exit; 
}

// 2. Ambil ID User dari session
$user_id = $_SESSION['user_id'];

// 3. Ambil data aktivitas hanya milik user yang sedang login
// Pastikan variabel koneksi di koneksi.php bernama $conn atau $koneksi (sesuaikan di bawah)
$query = mysqli_query($conn, "SELECT * FROM workouts WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Aktivitas</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .table-container {
            background: rgba(13, 17, 23, 0.9);
            border: 2px solid #5d3fd3;
            border-radius: 8px;
            padding: 20px;
            width: 85%;
            z-index: 10;
        }
        table { width: 100%; border-collapse: collapse; color: white; }
        th { border-bottom: 2px solid #00f2ff; padding: 12px; text-align: left; color: #00f2ff; text-transform: uppercase; font-size: 0.9rem; }
        td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 0.9rem; }
        
        /* Gaya untuk tombol aksi */
        .btn-edit { color: #00f2ff; text-decoration: none; margin-right: 15px; transition: 0.3s; }
        .btn-edit:hover { text-shadow: 0 0 10px #00f2ff; }
        .btn-delete { color: #ff4e4e; text-decoration: none; transition: 0.3s; }
        .btn-delete:hover { text-shadow: 0 0 10px #ff4e4e; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h1 class="side-logo">WORKOUT <span>HOME</span></h1>
            <nav class="menu">
                <a href="beranda.php"><i class="fas fa-home"></i> Beranda</a>
                <a href="tambah.php"><i class="fas fa-plus"></i> Tambah Aktivitas</a>
                <a href="riwayat.php" class="active"><i class="fas fa-history"></i> Riwayat Aktivitas</a>
                <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="table-container">
                <h2 style="margin-bottom: 20px; color: #00f2ff; letter-spacing: 1px;">RIWAYAT LATIHAN</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Aktivitas</th>
                            <th>Repetisi</th>
                            <th style="text-align: center;">Aksi</th> </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        // Pengulangan data dari database
                        while($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_aktivitas']; ?></td>
                            <td><?= $row['repetisi']; ?> Reps</td>
                            <td style="text-align: center;">
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus aktivitas ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>