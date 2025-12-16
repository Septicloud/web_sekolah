<?php
include 'koneksi.php';
session_start();

// Jika sudah login, lempar ke index
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];

    // Cek username
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $stored = $row['password'];

        // Periksa apakah nilai di DB tampak seperti hash
        $info = password_get_info($stored);
        $is_hashed = ($info['algo'] !== 0);

        if ($is_hashed) {
            if (password_verify($password, $stored)) {
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_stmt = mysqli_prepare($koneksi, "UPDATE user SET password = ? WHERE username = ?");
                    mysqli_stmt_bind_param($update_stmt, "ss", $new_hash, $username);
                    mysqli_stmt_execute($update_stmt);
                    mysqli_stmt_close($update_stmt);
                }
                $_SESSION['username'] = $row['username'];
                $success_message = 'Login Berhasil! Mengalihkan...';
            } else {
                $error_message = 'Password salah!';
            }
        } else {
            if ($stored === $password) {
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $update_stmt = mysqli_prepare($koneksi, "UPDATE user SET password = ? WHERE username = ?");
                mysqli_stmt_bind_param($update_stmt, "ss", $new_hash, $username);
                mysqli_stmt_execute($update_stmt);
                mysqli_stmt_close($update_stmt);

                $_SESSION['username'] = $row['username'];
                $success_message = 'Login Berhasil! Password Anda telah diamankan otomatis. Mengalihkan...';
            } else {
                $error_message = 'Password salah!';
            }
        }
    } else {
        $error_message = 'Username tidak ditemukan!';
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Admin - SLB Roza</title>
  
  <!-- PENTING: muat style global terlebih dahulu, lalu khusus halaman terakhir -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../CSS/login.css"> 

  <!-- gaya kecil lokal (tetap aman) -->
  <style>
    .password-group { position: relative; width: 100%; }
    .alert-box { background-color: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
    .success-box { background-color: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; }
    .fade-in { animation: fadeIn 300ms ease-in; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
  </style>
</head>
<body class="login-page">

  <div class="login-container container">
    <div class="brand">
      <img src="../assets/img/logosekolah.png" alt="Logo SLB Roza" onerror="this.style.display='none'">
      <h1 id="loginTitle">Panel Admin</h1>
      <p>Masuk ke akun Anda</p>
    </div>

    <?php if ($error_message): ?>
      <div class="alert-box fade-in">
        <span>⚠️</span> <?php echo $error_message; ?>
      </div>
    <?php endif; ?>

    <?php if ($success_message): ?>
      <div class="success-box fade-in" id="successBox">
        <span>✅</span> <?php echo $success_message; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      
      <div class="field-row">
        <label for="username">Username</label>
        <input 
          type="text" 
          id="username" 
          name="username" 
          autocomplete="username" 
          required 
          placeholder="Masukkan username"
          value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
        />
      </div>

      <div class="field-row">
        <label for="password">Password</label>
        <div class="password-group">
            <input 
              type="password" 
              id="password" 
              name="password" 
              autocomplete="current-password" 
              required 
              placeholder="Masukkan password"
            />
            <button type="button" class="toggle-pass" id="toggleBtn" title="Lihat Password">
              <img src="../assets/img/icons/visible.png" id="passIcon" alt="👁️">
            </button>
        </div>
      </div>

      <div class="row-between">
        <label class="checkbox">
            <input type="checkbox" id="remember" name="remember" /> 
            <span>Ingat saya</span>
        </label>
        <a href="lupa_password.php" class="secondary">Lupa password?</a>
      </div>

      <button class="btn" type="submit">Masuk</button>
      <center><a href="../index.php" class="" style="margin-top: 10px;">Kembali ke Beranda</a></center>
      
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 0.85rem; color: #888;">
        &copy; <?php echo date('Y'); ?> SLB Roza
    </div>
  </div>

  <script>
    // SHOW/HIDE PASSWORD (tanpa console output)
    const toggleBtn = document.getElementById('toggleBtn');
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('passIcon');

    if (toggleBtn && passwordInput) {
      toggleBtn.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        if (type === 'text') {
            icon.src = '../assets/img/icons/hide.png';
            toggleBtn.setAttribute('title','Sembunyikan password');
        } else {
            icon.src = '../assets/img/icons/visible.png';
            toggleBtn.setAttribute('title','Lihat password');
        }
      });
    }

    // Redirect halus setelah pesan sukses muncul
    (function(){
      const successBox = document.getElementById('successBox');
      if (successBox) {
        setTimeout(function(){
          window.location.href = 'index.php';
        }, 1200);
      }
    })();
  </script>

</body>
</html>
