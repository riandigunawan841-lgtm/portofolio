<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }
require_once '../config/koneksi.php';

// Logic Tambah Data
if(isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $tech = $_POST['tech'];
    $image = 'default.jpg'; // Idealnya gunakan fungsi move_uploaded_file() disini

    $stmt = $pdo->prepare("INSERT INTO portfolio (title, description, image, tech) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $desc, $image, $tech]);
    header("Location: portfolio.php?success=1");
}

// Logic Hapus Data
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: portfolio.php?deleted=1");
}

// Fetch Data
$stmt = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC");
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Portofolio | yongz.Dev Admin</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2222%22 fill=%22%230f172a%22/><text x=%2250%22 y=%2266%22 font-size=%2258%22 font-family=%22Arial, sans-serif%22 font-weight=%22bold%22 fill=%22%230dcaf0%22 text-anchor=%22middle%22>y</text></svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Manajemen Portofolio</h2>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Proyek</button>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table id="dataTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Proyek</th>
                            <th>Teknologi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($row['tech']) ?></span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger btn-delete"
                                        data-id="<?= $row['id'] ?>"
                                        data-title="<?= htmlspecialchars($row['title']) ?>">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Proyek Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Proyek</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Teknologi (Pisahkan dengan koma)</label>
                        <input type="text" name="tech" class="form-control" placeholder="PHP, Laravel, Vue" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });

        // Konfirmasi hapus pakai SweetAlert2, bukan confirm() bawaan browser
        document.querySelectorAll('.btn-delete').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const title = this.dataset.title;
                Swal.fire({
                    title: 'Hapus proyek ini?',
                    text: '"' + title + '" akan dihapus permanen dan tidak bisa dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '?delete=' + id;
                    }
                });
            });
        });

        // Notifikasi hasil aksi (tambah/hapus) dari parameter URL
        <?php if(isset($_GET['success'])): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Proyek baru berhasil ditambahkan.', timer: 2500, showConfirmButton: false });
        <?php endif; ?>
        <?php if(isset($_GET['deleted'])): ?>
        Swal.fire({ icon: 'success', title: 'Terhapus', text: 'Proyek berhasil dihapus.', timer: 2000, showConfirmButton: false });
        <?php endif; ?>
    </script>
</body>
</html>