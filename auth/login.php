<?php
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$sukses = '';


if (isset($_SESSION['flash'])) {
    $sukses = $_SESSION['flash'][0];
    unset($_SESSION['flash']);
}

$error = '';
$selected_access = $_POST['akses_login'] ?? 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, nama, username, password, role, no_hp, kota FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        if ($selected_access === 'admin' && $user['role'] !== 'admin') {
            $error = 'Akun "' . e($username) . '" memiliki akses User. Silakan pilih tab Akses User.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'       => (int)$user['id'],
                'nama'     => $user['nama'],
                'username' => $user['username'],
                'role'     => $user['role'],
                'no_hp'    => $user['no_hp'],
                'kota'     => $user['kota'],
            ];
            ensure_pelanggan_for_user($conn, $_SESSION['user']);
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sportify Jabodetabek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/sportify.css">
</head>
<body>
<div class="sp-auth-wrapper">
  <!-- Panel Kiri: Animasi Orang Sedang Berolahraga -->
  <div class="sp-auth-visual">
    <div class="d-flex justify-content-between align-items-center position-relative" style="z-index:2">
      <div class="d-flex align-items-center gap-2">
        <span class="sp-brand-badge">⚡</span>
        <div>
          <div class="fw-bold fs-4 lh-1">Sportify</div>
          <small class="text-white-50">Booking Lapangan &amp; Main Bareng Jabodetabek</small>
        </div>
      </div>
      <span class="badge bg-success bg-opacity-75 px-3 py-2 rounded-pill">6 Cabang Olahraga</span>
    </div>

    <!-- Ilustrasi SVG Animasi Atlet Berolahraga -->
    <div class="my-4 position-relative text-center" style="z-index:2">
      <svg viewBox="0 0 620 340" class="w-100" style="max-height:330px;" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="stadiumLight" cx="50%" cy="20%" r="60%">
            <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.32"/>
            <stop offset="60%" stop-color="#10b981" stop-opacity="0.12"/>
            <stop offset="100%" stop-color="#0f172a" stop-opacity="0"/>
          </radialGradient>
          <linearGradient id="pitchGround" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#065f46"/>
            <stop offset="50%" stop-color="#047857"/>
            <stop offset="100%" stop-color="#0f766e"/>
          </linearGradient>
        </defs>

        <!-- Stadium Glow -->
        <ellipse cx="310" cy="145" rx="280" ry="135" fill="url(#stadiumLight)" class="anim-glow"/>

        <!-- Ground Arena -->
        <ellipse cx="310" cy="292" rx="285" ry="30" fill="url(#pitchGround)" stroke="#34d399" stroke-opacity="0.4" stroke-width="2"/>
        <line x1="65" y1="292" x2="555" y2="292" stroke="#ffffff" stroke-opacity="0.25" stroke-width="2" stroke-dasharray="8 6"/>

        <!-- Speed Motion Lines -->
        <g stroke="#38bdf8" stroke-width="2.5" stroke-linecap="round" class="anim-speed">
          <line x1="78" y1="185" x2="42" y2="185"/>
          <line x1="90" y1="205" x2="50" y2="205"/>
          <line x1="72" y1="224" x2="36" y2="224"/>
        </g>

        <!-- ATLET 1: Pemain Sepak Bola / Futsal Menendang Bola -->
        <g transform="translate(135, 165)">
          <g class="anim-bob">
            <!-- Shadow -->
            <ellipse cx="0" cy="122" rx="28" ry="6" fill="#000" opacity="0.28"/>
            <!-- Back Leg -->
            <g transform="translate(-4, 52)" class="anim-leg-back">
              <line x1="0" y1="0" x2="-16" y2="42" stroke="#fbbf24" stroke-width="11" stroke-linecap="round"/>
              <rect x="-24" y="38" width="16" height="8" rx="4" fill="#ef4444"/>
            </g>
            <!-- Front Leg -->
            <g transform="translate(8, 52)" class="anim-leg-front">
              <line x1="0" y1="0" x2="20" y2="40" stroke="#f59e0b" stroke-width="11" stroke-linecap="round"/>
              <rect x="12" y="36" width="18" height="8" rx="4" fill="#ffffff"/>
            </g>
            <!-- Jersey Torso -->
            <path d="M -14 10 L 16 10 L 20 55 L -12 55 Z" fill="#ef4444" stroke="#fecaca" stroke-width="1.5"/>
            <text x="-3" y="38" fill="#fff" font-size="13" font-weight="800" font-family="sans-serif">10</text>
            <!-- Arms -->
            <g transform="translate(-10, 16)" class="anim-arm">
              <line x1="0" y1="0" x2="-22" y2="22" stroke="#fdba74" stroke-width="9" stroke-linecap="round"/>
            </g>
            <g transform="translate(15, 16)" style="transform-origin:0 0; animation: runLegBack 0.7s ease-in-out infinite;">
              <line x1="0" y1="0" x2="22" y2="18" stroke="#fdba74" stroke-width="9" stroke-linecap="round"/>
            </g>
            <!-- Head -->
            <circle cx="4" cy="-10" r="16" fill="#fdba74"/>
            <path d="M -12 -14 Q 2 -30 18 -14 Q 12 -22 -12 -14 Z" fill="#1e293b"/>
          </g>
        </g>

        <!-- Bola Sepak Animasi Meluncur -->
        <g transform="translate(185, 255)">
          <g class="anim-soccer-ball">
            <circle cx="0" cy="0" r="14" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
            <polygon points="0,-7 6,-2 4,6 -4,6 -6,-2" fill="#0f172a"/>
          </g>
        </g>

        <!-- ATLET 2: Pemain Basket Dribble & Jump -->
        <g transform="translate(325, 132)">
          <!-- Basketball Hoop -->
          <rect x="44" y="-65" width="7" height="218" fill="#94a3b8"/>
          <rect x="12" y="-70" width="44" height="32" rx="4" fill="#e2e8f0" fill-opacity="0.88" stroke="#f97316" stroke-width="2.5"/>
          <line x1="4" y1="-44" x2="26" y2="-44" stroke="#ea580c" stroke-width="4"/>
          <polygon points="6,-44 24,-44 20,-24 10,-24" fill="none" stroke="#ffffff" stroke-width="1.5" stroke-dasharray="3 2"/>

          <!-- Player Jumping -->
          <g class="anim-float">
            <!-- Back Leg -->
            <line x1="-6" y1="62" x2="-20" y2="106" stroke="#fb923c" stroke-width="10" stroke-linecap="round"/>
            <!-- Front Leg -->
            <line x1="8" y1="62" x2="18" y2="102" stroke="#fdba74" stroke-width="10" stroke-linecap="round"/>
            <!-- Sneakers -->
            <rect x="-28" y="102" width="16" height="8" rx="4" fill="#f97316"/>
            <rect x="12" y="98" width="16" height="8" rx="4" fill="#f97316"/>
            <!-- Basketball Jersey -->
            <path d="M -14 14 L 16 14 L 18 65 L -12 65 Z" fill="#2563eb"/>
            <text x="-4" y="45" fill="#facc15" font-size="13" font-weight="800" font-family="sans-serif">23</text>
            <!-- Shooting Arm -->
            <line x1="14" y1="18" x2="24" y2="-22" stroke="#fdba74" stroke-width="9" stroke-linecap="round"/>
            <line x1="-12" y1="20" x2="-26" y2="42" stroke="#fdba74" stroke-width="8" stroke-linecap="round"/>
            <!-- Head -->
            <circle cx="2" cy="-5" r="15" fill="#fdba74"/>
            <rect x="-13" y="-12" width="30" height="5" rx="2" fill="#f97316"/>
          </g>
          <!-- Animated Basketball -->
          <g transform="translate(24, -40)">
            <g class="anim-ball-bounce">
              <circle cx="0" cy="0" r="13" fill="#f97316" stroke="#7c2d12" stroke-width="2"/>
              <path d="M -12 0 Q 0 6 12 0" fill="none" stroke="#7c2d12" stroke-width="1.5"/>
              <line x1="0" y1="-13" x2="0" y2="13" stroke="#7c2d12" stroke-width="1.5"/>
            </g>
          </g>
        </g>

        <!-- ATLET 3: Pemain Badminton Smash -->
        <g transform="translate(495, 166)">
          <g class="anim-bob">
            <!-- Legs -->
            <line x1="-8" y1="54" x2="-22" y2="104" stroke="#e2e8f0" stroke-width="10" stroke-linecap="round"/>
            <line x1="10" y1="54" x2="22" y2="104" stroke="#cbd5e1" stroke-width="10" stroke-linecap="round"/>
            <rect x="-30" y="100" width="16" height="8" rx="4" fill="#10b981"/>
            <rect x="14" y="100" width="16" height="8" rx="4" fill="#10b981"/>
            <!-- Jersey -->
            <path d="M -14 10 L 16 10 L 18 58 L -12 58 Z" fill="#10b981"/>
            <!-- Racket Arm -->
            <g transform="translate(-10, 16)" class="anim-racket">
              <line x1="0" y1="0" x2="-28" y2="-24" stroke="#fed7aa" stroke-width="8" stroke-linecap="round"/>
              <!-- Badminton Racket -->
              <line x1="-28" y1="-24" x2="-52" y2="-46" stroke="#e2e8f0" stroke-width="3"/>
              <ellipse cx="-62" cy="-55" rx="13" ry="18" transform="rotate(-42 -62 -55)" fill="none" stroke="#facc15" stroke-width="3"/>
            </g>
            <!-- Balance Arm -->
            <line x1="14" y1="16" x2="30" y2="34" stroke="#fed7aa" stroke-width="8" stroke-linecap="round"/>
            <!-- Head -->
            <circle cx="2" cy="-10" r="15" fill="#fed7aa"/>
            <circle cx="14" cy="-14" r="7" fill="#0f172a"/>
          </g>
          <!-- Shuttlecock Flying -->
          <g transform="translate(-52, -45)">
            <g class="anim-shuttle">
              <polygon points="0,0 14,-14 18,4" fill="#ffffff" stroke="#cbd5e1" stroke-width="1"/>
              <circle cx="-2" cy="1" r="5" fill="#ef4444"/>
            </g>
          </g>
        </g>

        <!-- Floating Sport Pill Badges -->
        <g class="anim-float" transform="translate(24, 34)">
          <rect width="128" height="32" rx="16" fill="#ffffff" fill-opacity="0.14" stroke="#ffffff" stroke-opacity="0.25"/>
          <text x="16" y="21" fill="#ffffff" font-size="12.5" font-weight="700" font-family="sans-serif">⚽ Sepak Bola &amp; Futsal</text>
        </g>
        <g class="anim-float" style="animation-delay:0.8s" transform="translate(230, 18)">
          <rect width="142" height="32" rx="16" fill="#ffffff" fill-opacity="0.14" stroke="#ffffff" stroke-opacity="0.25"/>
          <text x="16" y="21" fill="#ffffff" font-size="12.5" font-weight="700" font-family="sans-serif">🏀 Basket &amp; Voli</text>
        </g>
        <g class="anim-float" style="animation-delay:1.4s" transform="translate(442, 34)">
          <rect width="154" height="32" rx="16" fill="#ffffff" fill-opacity="0.14" stroke="#ffffff" stroke-opacity="0.25"/>
          <text x="14" y="21" fill="#ffffff" font-size="12.5" font-weight="700" font-family="sans-serif">🏸 Badminton &amp; Mini Soccer</text>
        </g>
      </svg>
    </div>

    <!-- Bottom Highlights -->
    <div class="row g-3 position-relative" style="z-index:2">
      <div class="col-4">
        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
          <div class="fw-bold fs-5">14+ Venue</div>
          <small class="text-white-50">Referensi Jabodetabek</small>
        </div>
      </div>
      <div class="col-4">
        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
          <div class="fw-bold fs-5">Main Bareng</div>
          <small class="text-white-50">Cari Kawan Mabar</small>
        </div>
      </div>
      <div class="col-4">
        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
          <div class="fw-bold fs-5">Cek Jadwal</div>
          <small class="text-white-50">Kondisi Real-Time</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Panel Kanan: Form Login Dual Role -->
  <div class="sp-auth-form-pane">
    <div class="sp-auth-card">
      <div class="text-center mb-3">
        <span class="sp-brand justify-content-center mb-1">
          <span class="sp-brand-badge">⚽</span> Sportify
        </span>
        <p class="text-muted small mb-0">Masuk untuk booking lapangan &amp; gabung mabar</p>
      </div>

      <?php if ($sukses): ?><div class="alert alert-success py-2 small"><?= e($sukses) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?>

      <form method="post" id="loginForm">
        <!-- Pilihan 2 Akses Login -->
        <label class="form-label small fw-bold text-secondary">Pilih Mode Akses Login</label>
        <div class="btn-group w-100 mb-3" role="group">
          <input type="radio" class="btn-check" name="akses_login" id="aksesUser" value="user" <?= $selected_access !== 'admin' ? 'checked' : '' ?>>
          <label class="btn btn-outline-success fw-semibold" for="aksesUser">👤 User (Pemain)</label>

          <input type="radio" class="btn-check" name="akses_login" id="aksesAdmin" value="admin" <?= $selected_access === 'admin' ? 'checked' : '' ?>>
          <label class="btn btn-outline-danger fw-semibold" for="aksesAdmin">🛡️ Admin</label>
        </div>

        <div id="roleInfoBox" class="alert alert-light border small py-2 mb-3">
          <span id="roleInfoText">
            <strong>Akses User:</strong> Membuka Sewa Lapangan, Main Bareng, dan Cek Jadwal.
          </span>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small">Username</label>
          <input type="text" name="username" id="inputUsername" class="form-control form-control-lg fs-6" placeholder="Masukkan username" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small">Password</label>
          <input type="password" name="password" id="inputPassword" class="form-control form-control-lg fs-6" placeholder="Masukkan password" required>
        </div>
        <button class="btn sp-btn-crimson w-100 py-2 fs-6 mb-3">Masuk ke Sportify</button>
      </form>

      <!-- Tombol Demo Cepat untuk Pengujian 2 Role -->
      <div class="border-top pt-3">
        <div class="small text-muted fw-semibold mb-2">Akun Demo Cepat:</div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-success flex-fill" onclick="isiDemo('user','user123','user')">
            Demo User (user / user123)
          </button>
          <button type="button" class="btn btn-sm btn-outline-danger flex-fill" onclick="isiDemo('admin','admin123','admin')">
            Demo Admin (admin / admin123)
          </button>
        </div>
      </div>

      <p class="text-center mt-3 mb-0 small">
        Belum punya akun? <a href="register.php" class="fw-bold text-decoration-none text-danger">Daftar Sekarang</a>
      </p>
    </div>
  </div>
</div>

<script>
  const infoText = document.getElementById('roleInfoText');
  const rUser = document.getElementById('aksesUser');
  const rAdmin = document.getElementById('aksesAdmin');

  function updateRoleInfo() {
    if (rAdmin.checked) {
      infoText.innerHTML = '<strong>Akses Admin:</strong> Membuka semua tampilan (Dashboard, Lapangan, Mabar, Cek Jadwal, Pelanggan, Booking, &amp; Laporan PDF).';
    } else {
      infoText.innerHTML = '<strong>Akses User:</strong> Menampilkan akses Lapangan, Main Bareng, dan Cek Jadwal.';
    }
  }
  rUser.addEventListener('change', updateRoleInfo);
  rAdmin.addEventListener('change', updateRoleInfo);
  updateRoleInfo();

  function isiDemo(u, p, role) {
    document.getElementById('inputUsername').value = u;
    document.getElementById('inputPassword').value = p;
    if (role === 'admin') {
      rAdmin.checked = true;
    } else {
      rUser.checked = true;
    }
    updateRoleInfo();
  }
</script>
</body>
</html>
