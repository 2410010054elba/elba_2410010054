<?php
$success_message = '';
$error_message = '';

if ($_POST) {
    $player_id = $_POST['player_id'] ?? '';
    $nominal = $_POST['nominal'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    if ($player_id && $nominal && $payment_method) {
        // Simulasi proses pembayaran berhasil
        $success_message = "Transaksi berhasil! Top up {$nominal} untuk Genshin Impact dengan UID {$player_id} telah diproses. Pembayaran via {$payment_method}.";
    } else {
        $error_message = "Mohon lengkapi semua data yang diperlukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://public-frontend-cos.metadl.com/mgx/img/favicon.png" type="image/png">
    <title>Top Up Genshin Impact - ELBASTORE</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <a href="index.html" class="logo">ELBASTORE</a>
            <ul class="nav-menu">
                <li><a href="index.html">Home</a></li>
                <li><a href="topup.php">Top Up</a></li>
                <li><a href="promo.html">Promo</a></li>
                <li><a href="contact.html">Kontak</a></li>
            </ul>
            <div class="mobile-menu" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Game Header -->
    <section class="hero">
        <div class="container">
            <h1>🌟 Top Up Genshin Impact</h1>
            <p>Beli Genesis Crystal untuk wish karakter dan senjata 5 bintang favorit Anda!</p>
        </div>
    </section>

    <!-- Top Up Section -->
    <section class="games-section">
        <div class="container">
            <h2 class="section-title">Top Up Genesis Crystal</h2>
            
            <?php if ($success_message): ?>
            <div class="notification show" style="position: relative; transform: none; margin-bottom: 2rem; background: var(--success-green);">
                <?php echo $success_message; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
            <div class="notification show" style="position: relative; transform: none; margin-bottom: 2rem; background: #ef4444;">
                <?php echo $error_message; ?>
            </div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST" action="genshin.php" id="genshinForm">
                    <div class="form-group">
                        <label for="player_id">UID Genshin Impact</label>
                        <input type="text" class="form-control" id="player_id" name="player_id" 
                               placeholder="Masukkan UID Genshin Impact Anda" required>
                        <small style="color: var(--gray); font-size: 0.9rem;">
                            UID terdiri dari 9 digit angka. Contoh: 800123456
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="server">Server</label>
                        <select class="form-control" id="server" name="server" required>
                            <option value="">-- Pilih Server --</option>
                            <option value="Asia">Asia</option>
                            <option value="America">America</option>
                            <option value="Europe">Europe</option>
                            <option value="TW_HK_MO">TW, HK, MO</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Pilih Nominal Genesis Crystal</label>
                        <select class="form-control" id="nominal" name="nominal" required>
                            <option value="">-- Pilih Nominal Genesis Crystal --</option>
                            <option value="60 Genesis Crystal - Rp 15.000">60 Genesis Crystal - Rp 15.000</option>
                            <option value="300 + 30 Genesis Crystal - Rp 75.000">300 + 30 Genesis Crystal - Rp 75.000</option>
                            <option value="980 + 110 Genesis Crystal - Rp 250.000">980 + 110 Genesis Crystal - Rp 250.000</option>
                            <option value="1980 + 260 Genesis Crystal - Rp 500.000">1980 + 260 Genesis Crystal - Rp 500.000</option>
                            <option value="3280 + 600 Genesis Crystal - Rp 800.000">3280 + 600 Genesis Crystal - Rp 800.000</option>
                            <option value="6480 + 1600 Genesis Crystal - Rp 1.600.000">6480 + 1600 Genesis Crystal - Rp 1.600.000</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="DANA">DANA</option>
                            <option value="OVO">OVO</option>
                            <option value="GoPay">GoPay</option>
                            <option value="ShopeePay">ShopeePay</option>
                            <option value="Bank BCA">Bank BCA</option>
                            <option value="Bank BRI">Bank BRI</option>
                            <option value="Bank Mandiri">Bank Mandiri</option>
                            <option value="Bank BNI">Bank BNI</option>
                            <option value="Indomaret">Indomaret</option>
                            <option value="Alfamart">Alfamart</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success" style="width: 100%; padding: 1.2rem; font-size: 1.1rem;">
                        🌟 Beli Genesis Crystal Sekarang
                    </button>
                </form>
            </div>

            <!-- Game Info -->
            <div class="form-container" style="margin-top: 2rem;">
                <h3 style="color: var(--dark-blue); margin-bottom: 1rem;">📋 Cara Top Up Genshin Impact</h3>
                <ol style="color: var(--gray); line-height: 1.8;">
                    <li>Masukkan UID Genshin Impact Anda</li>
                    <li>Pilih server yang sesuai</li>
                    <li>Pilih nominal Genesis Crystal yang diinginkan</li>
                    <li>Pilih metode pembayaran</li>
                    <li>Klik "Beli Genesis Crystal Sekarang" dan lakukan pembayaran</li>
                    <li>Genesis Crystal akan langsung masuk ke akun Anda</li>
                </ol>
                <p style="color: var(--gray); margin-top: 1rem;">
                    <strong>Cara mencari UID:</strong><br>
                    Buka Genshin Impact → Tekan ESC → Settings → Account → UID akan terlihat di pojok kiri bawah
                </p>
                <div style="margin-top: 1rem; padding: 1rem; background: #f0f9ff; border-radius: 8px; border-left: 4px solid var(--light-blue);">
                    <p style="color: var(--dark-blue); font-weight: 600; margin-bottom: 0.5rem;">💡 Tips Genshin Impact:</p>
                    <p style="color: var(--gray); font-size: 0.9rem; margin: 0;">
                        Genesis Crystal dapat dikonversi menjadi Primogem dengan rasio 1:1. Gunakan untuk wish banner karakter atau senjata favorit Anda!
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>ELBASTORE</h3>
                    <p>Platform top up game terpercaya dengan layanan 24/7 dan harga terjangkau untuk semua gamer Indonesia.</p>
                </div>
                <div class="footer-section">
                    <h3>Layanan</h3>
                    <a href="topup.php">Top Up Game</a>
                    <a href="promo.html">Promo & Diskon</a>
                    <a href="contact.html">Customer Service</a>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p>📱 WhatsApp: 081935397035</p>
                    <p>📧 Email: support@elbastore.com</p>
                    <div class="social-links">
                        <a href="#" title="Facebook">📘</a>
                        <a href="#" title="Instagram">📷</a>
                        <a href="#" title="TikTok">🎵</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 ELBASTORE. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="./script.js"></script>
</body>

</html>