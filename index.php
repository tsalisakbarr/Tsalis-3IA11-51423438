<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location:login.php');
    exit;
}
require 'function.php';

// Fungsi format rupiah yang aman (langsung di sini biar cepat)
function rupiah($angka) {
    $angka = preg_replace('/[^0-9]/', '', $angka); // bersihkan semua selain angka
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

$wishlist = query("SELECT * FROM wishlist ORDER BY id_wishlist DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist App</title>

    <!-- Bootstrap 5.3 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="#">WishlistApp</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5 mt-5 flex-grow-1">
    <h2 class="text-center title mb-5">WISHLIST DATA</h2>

    <div class="neo-card p-4 p-md-5">
        <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="addData.php" class="btn btn-glow text-white">
                Tambah Item
            </a>
            <a href="export.php" target="_blank" class="btn btn-success text-white px-4 py-2 rounded-3">
                Export Excel
            </a>
        </div>

        <div class="table-responsive table-responsive-stack">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Item</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($wishlist as $row): ?>
                    <tr>
                        <td data-label="No"><?= $no++; ?></td>
                        <td data-label="Nama Item" class="text-start fw-500"><?= htmlspecialchars($row['nama_item']); ?></td>
                        <td data-label="Kategori"><?= htmlspecialchars($row['kategori']); ?></td>
                        <td data-label="Tanggal"><?= date('d M Y', strtotime($row['tanggal_ditambahkan'])); ?></td>
                        <td data-label="Harga" class="fw-bold text-warning">
                            <?= rupiah($row['harga_estimasi']); ?>
                        </td>
                        <td data-label="Status">
                            <?php 
                            $badge = $row['status'] == 'Dibeli' ? 'success' : 
                                    ($row['status'] == 'Pending' ? 'warning' : 'secondary');
                            ?>
                            <span class="badge bg-<?= $badge ?> badge-status"><?= $row['status']; ?></span>
                        </td>
                        <td data-label="Aksi">
                            <button class="btn btn-info aksi-btn text-white detail" data-id="<?= $row['id_wishlist']; ?>">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                            <a href="ubah.php?id=<?= $row['id_wishlist']; ?>" class="btn btn-warning aksi-btn">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id_wishlist']; ?>" class="btn btn-danger aksi-btn"
                               onclick="return confirm('Yakin hapus?')">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- FOOTER SELALU DI BAWAH -->
<footer class="text-center text-white">
    <div class="container">
        <p class="mb-0 fw-500">Dibuat oleh <strong>Tsalis Akbar</strong> (51423438)</p>
    </div>
</footer>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-0 rounded-4" style="backdrop-filter: blur(15px);">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Detail Wishlist</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detail-wishlist"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){
    $('.detail').click(function(){
        const id = $(this).data('id');
        $.post('detail.php', {id: id}, function(data){
            $('#detail-wishlist').html(data);
            new bootstrap.Modal('#detailModal').show();
        });
    });
});
</script>
</body>
</html>