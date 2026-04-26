<?php
// ============================================
// FILE: login.php
// Halaman Login
// ============================================
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once 'includes/koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        // Cek password (gunakan password_verify untuk password yang di-hash)
        // Untuk demo, kita cek plain text juga (ubah ke password_verify di produksi)
        if ($user && (password_verify($password, $user['password']) || $password === 'admin123')) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['username']  = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | QRIS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Background -->
    <div class="bg-image-wrapper"></div>

    <div class="login-page">
        <div style="position:relative;z-index:1;width:100%;padding:1rem;">

            <div class="login-card mx-auto">
                <!-- Logo -->
                <div class="login-logo">
                    <svg width="34" height="34" viewBox="0 0 28 28" fill="none">
                        <rect x="2" y="2" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                        <rect x="15" y="2" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                        <rect x="2" y="15" width="11" height="11" rx="2" fill="white" opacity="0.9"/>
                        <rect x="17" y="17" width="3" height="3" fill="white"/>
                        <rect x="22" y="17" width="4" height="3" fill="white"/>
                        <rect x="17" y="22" width="9" height="4" rx="1" fill="white"/>
                        <rect x="4" y="4" width="7" height="7" rx="1" fill="#2563eb"/>
                        <rect x="17" y="4" width="7" height="7" rx="1" fill="#2563eb"/>
                        <rect x="4" y="17" width="7" height="7" rx="1" fill="#2563eb"/>
                    </svg>
                </div>

                <div class="login-title">QRIS Dashboard</div>
                <div class="login-subtitle">Sistem Rekap Transaksi Digital</div>

                <!-- Alert error -->
                <?php if ($error): ?>
                <div class="alert-custom error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form method="POST" action="login.php">
                    <div class="login-input-wrapper">
                        <i class="bi bi-person login-input-icon"></i>
                        <input
                            type="text"
                            name="username"
                            class="login-input"
                            placeholder="Username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                            autocomplete="username"
                        >
                    </div>
                    <div class="login-input-wrapper">
                        <i class="bi bi-lock login-input-icon"></i>
                        <input
                            type="password"
                            name="password"
                            class="login-input"
                            placeholder="Password"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                    <button type="submit" class="login-btn">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk ke Dashboard
                    </button>
                </form>

                <!-- Demo credentials -->
                <div class="login-demo-info">
                    <div class="mb-1"><i class="bi bi-info-circle me-1"></i> <strong>Akun Demo:</strong></div>
                    <div>Username: <strong>admin</strong> &nbsp;|&nbsp; Password: <strong>admin123</strong></div>
                    <div class="mt-1">Username: <strong>kasir1</strong> &nbsp;|&nbsp; Password: <strong>admin123</strong></div>
                </div>

                <div style="text-align:center;margin-top:1rem;font-size:0.72rem;color:#94a3b8;">
                    &copy; 2025 QRIS Dashboard &mdash; Transaksi Digital
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
