<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
include 'csrf.php';

$csrfToken = csrf_token();

// AMBIL SEMUA DATA PENDIDIK
$stmt = mysqli_prepare($koneksi, "SELECT id, nama, jabatan, deskripsi, foto, created_at FROM pendidik ORDER BY created_at DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pendidik = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Pendidik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

    <!-- CONTENT -->
    <main class="content">
        <!-- Topbar -->
        <div class="topbar">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>👨‍🏫 Kelola Data Pendidik</h1>
            </div>
            <a href="../pendidik.php" class="btn btn-primary" target="_blank">
                <i class="fas fa-eye"></i> Lihat Halaman Pendidik
            </a>
        </div>

        <!-- Alert Success/Error -->
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            switch ($_GET['success']) {
                case 'added': echo '✅ Data pendidik berhasil ditambahkan!'; break;
                case 'updated': echo '✅ Data pendidik berhasil diupdate!'; break;
                case 'deleted': echo '✅ Data pendidik berhasil dihapus!'; break;
            }
            ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php
            switch ($_GET['error']) {
                case 'invalid_file': echo '❌ File tidak valid! Hanya JPG, PNG max 2MB yang diperbolehkan.'; break;
                case 'upload_failed': echo '❌ Upload gagal! Silakan coba lagi.'; break;
                case 'update_failed': echo '❌ Update gagal! Silakan coba lagi.'; break;
                case 'delete_failed': echo '❌ Hapus gagal! Silakan coba lagi.'; break;
            }
            ?>
        </div>
        <?php endif; ?>

        <!-- Tombol Tambah -->
        <div style="margin-bottom: 24px;">
            <button class="btn btn-success" onclick="openModal('addModal')">
                <i class="fas fa-plus"></i> Tambah Data Pendidik Baru
            </button>
        </div>

        <!-- Grid Pendidik -->
        <div class="card">
            <h2>Daftar Pendidik (<?= count($pendidik) ?>)</h2>
            
            <?php if (empty($pendidik)): ?>
                <div style="text-align: center; padding: 40px 20px; color: #999;">
                    <i class="fas fa-users" style="font-size: 64px; opacity: 0.3;"></i>
                    <p style="margin-top: 16px;">Belum ada data pendidik</p>
                </div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($pendidik as $p): ?>
                        <div class="photo-card">
                            <img src="../uploads/pendidik/<?= htmlspecialchars($p['foto']) ?>" 
                                 alt="<?= htmlspecialchars($p['nama']) ?>"
                                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'"
                                 style="height: 250px; object-fit: cover;">
                            <div class="body">
                                <h5><?= htmlspecialchars($p['nama']) ?></h5>
                                <span style="display: inline-block; background: #e3f2fd; color: #1976d2; padding: 4px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-bottom: 8px;">
                                    <?= htmlspecialchars($p['jabatan']) ?>
                                </span>
                                <p><?= htmlspecialchars(substr($p['deskripsi'], 0, 80)) ?><?= strlen($p['deskripsi']) > 80 ? '...' : '' ?></p>
                                <small style="color: #999;">
                                    <i class="far fa-clock"></i> 
                                    <?= date('d M Y', strtotime($p['created_at'])) ?>
                                </small>
                                <div class="actions" style="margin-top: 12px;">
                                    <button class="btn btn-primary btn-sm" onclick='editPendidik(<?= json_encode($p) ?>)'>
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deletePendidik(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['nama'])) ?>')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- MODAL TAMBAH PENDIDIK -->
    <div class="modal-bg" id="addModal">
        <div class="modal">
            <h3>➕ Tambah Pendidik Baru</h3>
            <form action="upload_pendidik.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <div>
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Budi Santoso, S.Pd">
                </div>
                
                <div>
                    <label>Jabatan *</label>
                    <input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Guru Kelas / Kepala Sekolah">
                </div>
                
                <div>
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" placeholder="Deskripsi singkat tentang pendidik..."></textarea>
                </div>
                
                <div>
                    <label>Upload Foto * (JPG, PNG max 2MB)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                    <small style="color: #666;">Format: JPG, PNG | Ukuran maksimal: 2MB</small>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-danger" onclick="closeModal('addModal')">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENDIDIK -->
    <div class="modal-bg" id="editModal">
        <div class="modal">
            <h3>✏️ Edit Data Pendidik</h3>
            <form action="update_pendidik.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <input type="hidden" name="id" id="edit_id">
                
                <div>
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                </div>
                
                <div>
                    <label>Jabatan *</label>
                    <input type="text" name="jabatan" id="edit_jabatan" class="form-control" required>
                </div>
                
                <div>
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                </div>
                
                <div>
                    <label>Foto Saat Ini:</label>
                    <img id="edit_preview" src="" style="width: 100%; max-height: 250px; object-fit: cover; border-radius: 8px; margin-bottom: 12px;">
                </div>
                
                <div>
                    <label>Ganti Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small style="color: #666;">Kosongkan jika tidak ingin mengganti foto</small>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <button type="button" class="btn btn-danger" onclick="closeModal('editModal')">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

        <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Modal Functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.querySelectorAll('.modal-bg').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id);
                }
            });
        });

        // Edit Pendidik Function
        function editPendidik(pendidik) {
            document.getElementById('edit_id').value = pendidik.id;
            document.getElementById('edit_nama').value = pendidik.nama;
            document.getElementById('edit_jabatan').value = pendidik.jabatan;
            document.getElementById('edit_deskripsi').value = pendidik.deskripsi || '';

            // perbaiki path foto (ikut yang di kartu: ../uploads/pendidik/)
            document.getElementById('edit_preview').src = '../uploads/pendidik/' + pendidik.foto;

            openModal('editModal');
        }

        // 🔥 Delete Pendidik dengan SweetAlert2
        const csrfToken = <?= json_encode($csrfToken) ?>;
        function deletePendidik(id, nama) {
            Swal.fire({
                title: "Hapus Data Pendidik?",
                html: `Yakin ingin menghapus data pendidik <b>"${nama}"</b>?<br>Data yang sudah dihapus tidak dapat dikembalikan.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'deleted_pendidik.php';

                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'id';
                    input.value = id;

                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = 'csrf_token';
                    csrfInput.value = csrfToken;

                    form.appendChild(input);
                    form.appendChild(csrfInput);
                    document.body.appendChild(form);

                    form.submit();
                }
            });
        }

        // Auto hide alert after 3 seconds
        setTimeout(function() {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>


    <style>
        /* Alert Style */
        .alert {
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border-left: 4px solid #198754;
        }
        .alert-danger {
            background: #f8d7da;
            color: #842029;
            border-left: 4px solid #dc3545;
        }
        
        /* Pendidik Card Specific */
        .photo-card h5 {
            margin-bottom: 8px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .photo-card img {
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .photo-card:hover img {
            transform: scale(1.05);
        }
        
        /* Responsive images */
        @media (max-width: 768px) {
            .photo-card img {
                height: 200px !important;
            }
        }
        
        @media (max-width: 600px) {
            .photo-card img {
                height: 180px !important;
            }
        }
    </style>
</body>
</html>