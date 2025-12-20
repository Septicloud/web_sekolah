<?php
include 'admin_session/koneksi.php';

// Ambil data video
$query_video = "SELECT * FROM galeri_video ORDER BY created_at DESC";
$result_video = mysqli_query($koneksi, $query_video);

// Ambil data foto
$query_foto = "SELECT * FROM photos ORDER BY created_at DESC";
$result_foto = mysqli_query($koneksi, $query_foto);

// Fungsi untuk convert URL YouTube jadi embed
function getYouTubeEmbedUrl($url) {
    $video_id = '';
    if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $url, $id)) {
        $video_id = $id[1];
    } else if (preg_match('/youtu\.be\/([^\&\?\/]+)/', $url, $id)) {
        $video_id = $id[1];
    } else if (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $url, $id)) {
        $video_id = $id[1];
    }
    return $video_id ? "https://www.youtube.com/embed/{$video_id}" : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - SLB Roza</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <div class="container my-5">
        <div class="section-header">
            <h2><i class="bi bi-camera-fill"></i> Galeri Foto</h2>
            <p class="text-muted">Dokumentasi kegiatan dan momen berharga di SLB Roza</p>
        </div>

        <div class="gallery-grid">
          <?php
        $foto = mysqli_query($koneksi, "SELECT * FROM photos ORDER BY created_at DESC");
        if (mysqli_num_rows($foto) > 0):
            while ($f = mysqli_fetch_assoc($foto)):
        ?>
                    <div class="gallery-card">
                        <div class="img-wrapper">
                            <img src="uploads/galeri/<?= htmlspecialchars($f['file_foto']) ?>" 
                                 alt="<?= htmlspecialchars($f['nama_foto']) ?>"
                                 onerror="this.src=''">
                        </div>
                        <div class="card-content">
                            <h3 class="card-title"><?= htmlspecialchars($f['nama_foto']) ?></h3>
                            <p class="card-desc"><?= htmlspecialchars($f['deskripsi']) ?></p>
                            <div class="card-meta">
                                <i class="bi bi-calendar3"></i> 
                                <?= date('d F Y', strtotime($f['created_at'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-images" style="font-size: 3rem; color: #dee2e6;"></i>
                    <p class="mt-3 text-muted">Belum ada foto yang diunggah.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <hr class="container" style="opacity: 0.1;">
    
    <div class="container my-5">
        <div class="section-header">
            <h2><i class="bi bi-play-circle-fill"></i> Galeri Video</h2>
            <p class="text-muted">Cuplikan aktivitas dan kreativitas siswa</p>
        </div>

        <div class="gallery-grid">
            <?php if (mysqli_num_rows($result_video) > 0): ?>
                <?php while ($v = mysqli_fetch_assoc($result_video)): ?>
                    <div class="gallery-card">
                        <div class="video-wrapper">
                            <iframe 
                                src="<?= getYouTubeEmbedUrl($v['youtube_url']) ?>" 
                                title="<?= htmlspecialchars($v['judul']) ?>"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="card-content">
                            <h3 class="card-title"><?= htmlspecialchars($v['judul']) ?></h3>
                            <p class="card-desc"><?= htmlspecialchars($v['deskripsi']) ?></p>
                            <div class="card-meta">
                                <i class="bi bi-clock"></i>
                                <?= date('d F Y', strtotime($v['created_at'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-film" style="font-size: 3rem; color: #dee2e6;"></i>
                    <p class="mt-3 text-muted">Belum ada video yang diunggah.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="container my-5">
        <div class="section-header">
            <h2><i class="bi bi-play-circle-fill"></i> Galeri Instagram</h2>
            <p class="text-muted">Dokumentasi yang ada di Instagram</p>
        </div>

        <!-- LightWidget WIDGET --><script src="https://cdn.lightwidget.com/widgets/lightwidget.js"></script><iframe src="//lightwidget.com/widgets/1e3726d5a3885799ad3899811d57878c.html" scrolling="no" allowtransparency="true" class="lightwidget-widget" style="width:100%;border:0;overflow:hidden;"></iframe>
        
    </div>
    
    <?php include 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
