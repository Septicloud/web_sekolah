<?php
include 'admin_session/koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM pendidik ORDER BY created_at DESC");

// Hitung jumlah pendidik
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SLB Roza - Pendidik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="CSS/style.css" rel="stylesheet">
</head>
<body>
  <?php include 'partials/header.php'; ?>

  <div class="container my-5">
    <div class="pendidik-header text-center mb-4">
      <h2 class="pendidik-title">Struktur Organigram SLB BC Roudhotul Zannah</h2>
      <p class="text-muted mb-0">Struktur organisasi sekolah</p>
      <?php if ($total > 0): ?>
        <p class="text-muted mb-0">Total Pendidik: <?= $total?></p>
      <?php endif;?>
    </div>

    <?php if ($total > 0): ?>
      <div class="pendidik-grid">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <!-- FOTO ORGANIGRAM -->
          <div class="pendidik-card">
            <div class="pendidik-image-wrapper">
              <img src="uploads/pendidik/<?= $row['foto'] ?>"
                   class="pendidik-organigram"
                   alt="Struktur Organigram">
            </div>

            <div class="pendidik-card-body text-center">
              <p class="mb-0"><strong><?= htmlspecialchars($row['nama']) ?></strong></p>
              <p class="mb-0" style="display: inline-block; background: #e3f2fd; color: #1976d2; padding: 4px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-bottom: 8px;"><strong><?= htmlspecialchars($row['jabatan']) ?></strong></p>
            </div>
          </div>
          <!-- END ORGANIGRAM -->
        <?php endwhile; ?>
      </div>

    <?php else: ?>
      <div class="pendidik-empty text-center">
        <i class="bi bi-people-fill"></i>
        <p class="text-muted mb-0">Belum ada data pendidik.</p>
      </div>
    <?php endif; ?>
  </div>

  <?php include 'partials/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
