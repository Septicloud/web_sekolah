<?php
require_once 'koneksi.php';

/**
 * Pastikan cookie session berlaku untuk seluruh project /cssRapi/
 * Ini sering jadi penyebab utama: login sukses tapi index.php tetap dianggap belum login.
 */
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/cssRapi/',   // SESUAI URL kamu
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();
include 'csrf.php';

// Jika sudah login, lempar ke dashboard
if (!empty($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error_message = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT username, password FROM `user` WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $stored_raw = (string)($row['password'] ?? '');
            $stored = trim($stored_raw);

            // Deteksi jenis password yang tersimpan
            $is_bcrypt = (preg_match('/^\$2[ayb]\$/', $stored) === 1);
            $is_md5  = (preg_match('/^[a-f0-9]{32}$/i', $stored) === 1);
            $is_sha1 = (preg_match('/^[a-f0-9]{40}$/i', $stored) === 1);

            $password_ok = false;

            if ($is_bcrypt) {
                $password_ok = password_verify($password, $stored);
            } elseif ($is_md5) {
                $password_ok = hash_equals(strtolower($stored), md5($password));
            } elseif ($is_sha1) {
                $password_ok = hash_equals(strtolower($stored), sha1($password));
            } else {
                // plaintext
                $password_ok = hash_equals($stored, $password) || hash_equals($stored_raw, $password);
            }

            if ($password_ok) {
                // Jika bukan bcrypt, upgrade ke bcrypt otomatis
                if (!$is_bcrypt) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $up = mysqli_prepare($koneksi, "UPDATE `user` SET password = ? WHERE username = ? LIMIT 1");
                    mysqli_stmt_bind_param($up, "ss", $new_hash, $username);
                    mysqli_stmt_execute($up);
                    mysqli_stmt_close($up);
                }

                // Set session + amankan session id
                $_SESSION['username'] = $row['username'];
                $_SESSION['login_success'] = true;
                session_regenerate_id(true);
                session_write_close();

                // Redirect server-side (pasti)
                header("Location: index.php");
                exit;
            } else {
                $error_message = 'Password salah!';
            }
        } else {
            $error_message = 'Username tidak ditemukan!';
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Admin - SLB Roza</title>

  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../CSS/login.css">

  <style>
    .password-group { position: relative; width: 100%; }
    .alert-box { background-color: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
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

    <?php if (!empty($error_message)): ?>
      <div class="alert-box fade-in">
        <span>⚠️</span> <?php echo htmlspecialchars($error_message); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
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
      <center><a href="../index.php" style="margin-top: 10px;">Kembali ke Beranda</a></center>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 0.85rem; color: #888;">
      &copy; <?php echo date('Y'); ?> SLB Roza
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    <?php if (isset($_GET['logout']) && $_GET['logout'] === '1'): ?>
      Swal.fire({
        icon: 'success',
        title: 'Logout berhasil',
        text: 'Anda telah keluar dari akun.',
        confirmButtonColor: '#667eea'
      });
    <?php endif; ?>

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
  
  </script>

</body>
</html>
