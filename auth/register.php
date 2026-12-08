<?php
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';
$nama = $username = $no_hp = '';
$kota = 'Kota Jakarta Selatan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $kota     = trim($_POST['kota'] ?? 'Kota Jakarta Selatan');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua kolom wajib diisi!';
    } elseif (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $username)) {
        $error = 'Username 4-20 karakter, hanya huruf, angka, dan underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirm) {
        $error = 'Konfirmasi password tidak sama!';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Username sudah dipakai, pilih yang lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            $stmt = $conn->prepare("INSERT INTO users (nama, username, password, role, no_hp, kota) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('ssssss', $nama, $username, $hash, $role, $no_hp, $kota);
            $stmt->execute();
            $newUid = (int)$conn->insert_id;

            ensure_pelanggan_for_user($conn, [
                'id'    => $newUid,
                'nama'  => $nama,
                'no_hp' => $no_hp,
                'kota'  => $kota,
            ]);

            flash('Pendaftaran akun User berhasil! Silakan login.');
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun - Sportify Jabodetabek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/sportify.css">
</head>
<body>
<div class="sp-auth-wrapper">
  <div class="sp-auth-visual">
    <div class="d-flex align-items-center gap-2">
      <span class="sp-brand-badge">⚡</span>
      <div>
        <div class="fw-bold fs-4 lh-1">Sportify</div>
        <small class="text-white-50">Komunitas Olahraga Jabodetabek</small>
      </div>
    </div>

    <div class="my-4 text-center">
      <svg viewBox="0 0 540 280" class="w-100" style="max-height:280px" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="270" cy="240" rx="230" ry="22" fill="#065f46" stroke="#34d399" stroke-opacity="0.4" stroke-width="2"/>
        <!-- Pelari / Olahragawan Pemanasan & Lari -->
        <g transform="translate(150, 125)" class="anim-bob">
          <g transform="translate(-4, 52)" class="anim-leg-back">
            <line x1="0" y1="0" x2="-16" y2="42" stroke="#38bdf8" stroke-width="10" stroke-linecap="round"/>
          </g>
          <g transform="translate(8, 52)" class="anim-leg-front">
            <line x1="0" y1="0" x2="18" y2="42" stroke="#0ea5e9" stroke-width="10" stroke-linecap="round"/>
          </g>
          <path d="M -13 10 L 15 10 L 18 55 L -10 55 Z" fill="#f97316"/>
          <g transform="translate(-10, 16)" class="anim-arm">
            <line x1="0" y1="0" x2="-20" y2="20" stroke="#fdba74" stroke-width="8" stroke-linecap="round"/>
          </g>
          <circle cx="3" cy="-8" r="14" fill="#fdba74"/>
        </g>
        <!-- Pemain Voli Smash -->
        <g transform="translate(360, 118)" class="anim-float">
          <line x1="-8" y1="54" x2="-18" y2="96" stroke="#a855f7" stroke-width="10" stroke-linecap="round"/>
          <line x1="8" y1="54" x2="18" y2="96" stroke="#9333ea" stroke-width="10" stroke-linecap="round"/>
          <path d="M -14 10 L 14 10 L 16 55 L -12 55 Z" fill="#10b981"/>
          <line x1="12" y1="14" x2="28" y2="-20" stroke="#fdba74" stroke-width="8" stroke-linecap="round"/>
          <circle cx="2" cy="-8" r="14" fill="#fdba74"/>
          <circle cx="36" cy="-34" r="13" fill="#facc15" stroke="#2563eb" stroke-width="2" class="anim-ball-bounce"/>
        </g>
      </svg>
      <h4 class="fw-bold mt-2">Gabung &amp; Booking Lapangan Favoritmu</h4>
      <p class="text-white-50 small mb-0">Sepak Bola • Futsal • Basket • Voli • Mini Soccer • Badminton</p>
    </div>

    <div class="small text-white-50">
      Daftar gratis sebagai Member User untuk akses Lapangan, Main Bareng, dan Cek Jadwal se-Jabodetabek.
    </div>
  </div>

  <div class="sp-auth-form-pane">
    <div class="sp-auth-card">
      <div class="text-center mb-3">
        <span class="sp-brand justify-content-center mb-1">
          <span class="sp-brand-badge">⚽</span> Daftar Akun Sportify
        </span>
        <p class="text-muted small mb-0">Buat akun Member (User) baru</p>
      </div>
      <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?>

      <form method="post">
        <div class="mb-2">
          <label class="form-label small fw-semibold">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" value="<?= e($nama) ?>" required autofocus>
        </div>
        <div class="row g-2 mb-2">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Username</label>
            <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control" value="<?= e($no_hp) ?>" placeholder="0812...">
          </div>
        </div>
        <div class="mb-2">
          <label class="form-label small fw-semibold">Domisili Jabodetabek</label>
          <select name="kota" class="form-select">
            <?php foreach (daftar_kota_jabodetabek() as $k): ?>
              <option value="<?= e($k) ?>" <?= $kota === $k ? 'selected' : '' ?>><?= e($k) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Konfirmasi Password</label>
            <input type="password" name="konfirmasi" class="form-control" required>
          </div>
        </div>
        <button class="btn sp-btn-crimson w-100 py-2">Daftar Sekarang</button>
      </form>

      <p class="text-center mt-3 mb-0 small">
        Sudah punya akun? <a href="login.php" class="fw-bold text-decoration-none text-danger">Login</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
