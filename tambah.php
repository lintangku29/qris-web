<?php
// ============================================
// FILE: tambah.php
// Halaman Tambah Transaksi (CREATE)
// ============================================
require_once 'includes/session.php';
require_once 'includes/koneksi.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode        = generateKode($conn);
    $tanggal     = $_POST['tanggal'] ?? '';
    $waktu       = $_POST['waktu'] ?? date('H:i:s');
    $jenis       = $_POST['jenis'] ?? '';
    $metode      = $_POST['metode'] ?? '';
    $nominal_raw = str_replace(['.', ',', 'Rp', ' '], '', $_POST['nominal'] ?? '');
    $nominal     = (float)$nominal_raw;
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $status      = $_POST['status'] ?? 'sukses';

    // Validasi
    if (empty($tanggal) || empty($jenis) || empty($metode) || $nominal <= 0) {
        $error = 'Semua field wajib diisi dengan benar!';
    } elseif (!in_array($jenis, ['masuk', 'keluar', 'refund'])) {
        $error = 'Jenis transaksi tidak valid!';
    } else {
        $stmt = $conn->prepare("INSERT INTO transaksi (kode_transaksi, tanggal, waktu, jenis, metode, nominal, keterangan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssdss", $kode, $tanggal, $waktu, $jenis, $metode, $nominal, $keterangan, $status);

        if ($stmt->execute()) {
            $success = "Transaksi <strong>$kode</strong> berhasil ditambahkan!";
        } else {
            $error = 'Gagal menyimpan transaksi: ' . $conn->error;
        }
        $stmt->close();
    }
}

$today = date('Y-m-d');
$now   = date('H:i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi | QRIS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
            <div>
                <div class="page-title">Tambah Transaksi</div>
                <div class="page-subtitle">Input data transaksi baru</div>
            </div>
        </div>
        <div class="topbar-right">
            <a href="riwayat.php" class="btn-secondary-custom" style="padding:0.45rem 1rem;font-size:0.8rem;">
                <i class="bi bi-list-ul"></i> Lihat Riwayat
            </a>
        </div>
    </div>

    <div class="page-content">
        <div class="row g-4">
            <!-- FORM TAMBAH -->
            <div class="col-lg-8">
                <div class="form-card">

                    <?php if ($success): ?>
                    <div class="alert-custom success">
                        <i class="bi bi-check-circle-fill"></i>
                        <?= $success ?>
                        <a href="tambah.php" style="margin-left:auto;color:inherit;font-weight:700;text-decoration:none;">+ Tambah Lagi</a>
                    </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="alert-custom error">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?= $error ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="tambah.php" id="formTambah">

                        <!-- SECTION: Info Dasar -->
                        <div class="form-section-title"><i class="bi bi-info-circle"></i> Informasi Dasar</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Tanggal Transaksi *</label>
                                <input type="date" name="tanggal" class="form-control-custom"
                                    value="<?= $_POST['tanggal'] ?? $today ?>" max="<?= $today ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Waktu Transaksi *</label>
                                <input type="time" name="waktu" class="form-control-custom"
                                    value="<?= $_POST['waktu'] ?? $now ?>" required>
                            </div>
                        </div>

                        <!-- SECTION: Jenis & Metode -->
                        <div class="form-section-title"><i class="bi bi-credit-card"></i> Jenis & Metode</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Jenis Transaksi *</label>
                                <select name="jenis" class="form-control-custom" required id="jenisSelect">
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="masuk" <?= ($_POST['jenis']??'')==='masuk'?'selected':'' ?>>📥 Masuk (Pendapatan)</option>
                                    <option value="keluar" <?= ($_POST['jenis']??'')==='keluar'?'selected':'' ?>>📤 Keluar (Pengeluaran)</option>
                                    <option value="refund" <?= ($_POST['jenis']??'')==='refund'?'selected':'' ?>>🔄 Refund</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Metode Pembayaran *</label>
                                <select name="metode" class="form-control-custom" required>
                                    <option value="">-- Pilih Metode --</option>
                                    <optgroup label="Digital">
                                        <option value="QRIS" <?= ($_POST['metode']??'')==='QRIS'?'selected':'' ?>>QRIS</option>
                                        <option value="Transfer Bank" <?= ($_POST['metode']??'')==='Transfer Bank'?'selected':'' ?>>Transfer Bank</option>
                                        <option value="GoPay" <?= ($_POST['metode']??'')==='GoPay'?'selected':'' ?>>GoPay</option>
                                        <option value="OVO" <?= ($_POST['metode']??'')==='OVO'?'selected':'' ?>>OVO</option>
                                        <option value="Dana" <?= ($_POST['metode']??'')==='Dana'?'selected':'' ?>>Dana</option>
                                        <option value="ShopeePay" <?= ($_POST['metode']??'')==='ShopeePay'?'selected':'' ?>>ShopeePay</option>
                                        <option value="LinkAja" <?= ($_POST['metode']??'')==='LinkAja'?'selected':'' ?>>LinkAja</option>
                                    </optgroup>
                                    <optgroup label="Tunai">
                                        <option value="Tunai" <?= ($_POST['metode']??'')==='Tunai'?'selected':'' ?>>Tunai / Cash</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>

                        <!-- SECTION: Nominal & Keterangan -->
                        <div class="form-section-title"><i class="bi bi-cash-coin"></i> Nominal & Keterangan</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label class="form-label-custom">Nominal (Rupiah) *</label>
                                <div style="position:relative;">
                                    <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#64748b;font-weight:700;font-size:0.85rem;">Rp</span>
                                    <input type="text" name="nominal" id="nominalInput" class="form-control-custom"
                                        style="padding-left:2.5rem;"
                                        placeholder="0" required
                                        value="<?= $_POST['nominal'] ?? '' ?>"
                                        autocomplete="off">
                                </div>
                                <small style="color:#94a3b8;font-size:0.72rem;">Ketik angka, otomatis diformat</small>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label-custom">Status Transaksi</label>
                                <select name="status" class="form-control-custom">
                                    <option value="sukses" <?= ($_POST['status']??'')==='sukses'?'selected':'' ?>>✅ Sukses</option>
                                    <option value="pending" <?= ($_POST['status']??'')==='pending'?'selected':'' ?>>⏳ Pending</option>
                                    <option value="gagal" <?= ($_POST['status']??'')==='gagal'?'selected':'' ?>>❌ Gagal</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-custom">Keterangan / Deskripsi</label>
                                <textarea name="keterangan" class="form-control-custom" rows="3"
                                    placeholder="Contoh: Pembayaran makan siang, Bayar supplier..."
                                    style="resize:vertical;"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- PREVIEW -->
                        <div id="previewBox" style="display:none;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:1rem;margin-bottom:1.5rem;">
                            <div style="font-size:0.75rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.5rem;">Preview Transaksi</div>
                            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;">
                                <div>
                                    <span id="previewJenis" class="badge-jenis" style="font-size:0.8rem;"></span>
                                </div>
                                <div style="font-family:'Space Grotesk',sans-serif;font-size:1.25rem;font-weight:800;" id="previewNominal"></div>
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                            <button type="submit" class="btn-primary-custom">
                                <i class="bi bi-plus-circle-fill"></i>
                                Simpan Transaksi
                            </button>
                            <a href="dashboard.php" class="btn-secondary-custom">
                                <i class="bi bi-x-circle"></i>
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <!-- TIPS SIDEBAR -->
            <div class="col-lg-4">
                <!-- Panduan QRIS -->
                <div class="card-glass mb-3">
                    <div class="card-header-custom">
                        <div class="card-title-custom"><i class="bi bi-qr-code-scan"></i> Apa itu QRIS?</div>
                    </div>
                    <div style="padding:1.25rem;font-size:0.83rem;color:#475569;line-height:1.7;">
                        <p><strong>QRIS (Quick Response Code Indonesian Standard)</strong> adalah standar QR Code pembayaran nasional yang ditetapkan oleh Bank Indonesia.</p>
                        <div class="divider"></div>
                        <div style="display:flex;flex-direction:column;gap:0.5rem;">
                            <div style="display:flex;gap:0.5rem;align-items:flex-start;">
                                <span style="color:#10b981;font-size:1rem;">✓</span>
                                <span>Satu QR untuk semua e-wallet</span>
                            </div>
                            <div style="display:flex;gap:0.5rem;align-items:flex-start;">
                                <span style="color:#10b981;">✓</span>
                                <span>Transaksi real-time & aman</span>
                            </div>
                            <div style="display:flex;gap:0.5rem;align-items:flex-start;">
                                <span style="color:#10b981;">✓</span>
                                <span>MDR maksimal 0.7% untuk UMKM</span>
                            </div>
                            <div style="display:flex;gap:0.5rem;align-items:flex-start;">
                                <span style="color:#10b981;">✓</span>
                                <span>Didukung 50+ bank & e-wallet</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panduan Input -->
                <div class="card-glass">
                    <div class="card-header-custom">
                        <div class="card-title-custom"><i class="bi bi-lightbulb-fill"></i> Tips Input</div>
                    </div>
                    <div style="padding:1.25rem;font-size:0.82rem;color:#475569;line-height:1.7;">
                        <div style="margin-bottom:0.75rem;">
                            <div style="font-weight:700;color:#1e293b;margin-bottom:0.2rem;">📥 Transaksi Masuk</div>
                            <div>Pendapatan dari penjualan, pembayaran customer, dll.</div>
                        </div>
                        <div style="margin-bottom:0.75rem;">
                            <div style="font-weight:700;color:#1e293b;margin-bottom:0.2rem;">📤 Transaksi Keluar</div>
                            <div>Pengeluaran operasional, gaji, beli bahan baku, dll.</div>
                        </div>
                        <div>
                            <div style="font-weight:700;color:#1e293b;margin-bottom:0.2rem;">🔄 Refund</div>
                            <div>Pengembalian dana ke customer karena pembatalan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
// Format nominal input
const nominalInput = document.getElementById('nominalInput');
const jenisSelect  = document.getElementById('jenisSelect');
const previewBox   = document.getElementById('previewBox');
const previewNominal = document.getElementById('previewNominal');
const previewJenis   = document.getElementById('previewJenis');

nominalInput.addEventListener('input', function () {
    let val = this.value.replace(/\D/g, '');
    this.value = val ? parseInt(val).toLocaleString('id-ID') : '';
    updatePreview();
});

jenisSelect.addEventListener('change', updatePreview);

function updatePreview() {
    const nominal = nominalInput.value;
    const jenis   = jenisSelect.value;
    if (nominal && jenis) {
        previewBox.style.display = 'block';
        const colors = { masuk: '#10b981', keluar: '#ef4444', refund: '#f59e0b' };
        const icons  = { masuk: '↓', keluar: '↑', refund: '↺' };
        previewNominal.style.color = colors[jenis] || '#1e293b';
        previewNominal.textContent = (jenis==='keluar'?'-':'') + 'Rp ' + nominal;
        previewJenis.textContent   = (icons[jenis]||'') + ' ' + jenis.charAt(0).toUpperCase()+jenis.slice(1);
        previewJenis.className     = 'badge-jenis ' + jenis;
    } else {
        previewBox.style.display = 'none';
    }
}

// Strip format before submit
document.getElementById('formTambah').addEventListener('submit', function() {
    let val = nominalInput.value.replace(/\./g, '').replace(/,/g, '');
    nominalInput.value = val;
});
</script>
</body>
</html>
