<?php
$success_message = '';
$error_message = '';

if ($_POST) {
    $player_id = $_POST['player_id'] ?? '';
    $nominal = $_POST['nominal'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    if ($player_id && $nominal && $payment_method) {
        // Simulasi proses pembayaran berhasil
        $success_message = "Transaksi berhasil! Top up {$nominal} untuk Free Fire dengan ID {$player_id} telah diproses. Pembayaran via {$payment_method}.";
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
    <title>Top Up Free Fire - ELBASTORE</title>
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
            <h1>🔥 Top Up Free Fire</h1>
            <p>Beli Diamond Free Fire dengan harga terbaik dan proses super cepat!</p>
        </div>
    </section>

    <!-- Top Up Section -->
    <section class="games-section">
        <div class="container">
            <h2 class="section-title">Top Up Diamond Free Fire</h2>
            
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
                <form method="POST" action="ff.php" id="ffForm">
                    <div class="form-group">
                        <label for="player_id">Player ID Free Fire</label>
                        <input type="text" class="form-control" id="player_id" name="player_id" 
                               placeholder="Masukkan Player ID Free Fire Anda" required>
                        <small style="color: var(--gray); font-size: 0.9rem;">
                            Player ID terdiri dari 9-10 digit angka. Contoh: 1234567890
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Pilih Nominal Diamond</label>
                        <select class="form-control" id="nominal" name="nominal" required>
                            <option value="">-- Pilih Nominal Diamond --</option>
                            <option value="70 Diamond - Rp 10.000">70 Diamond - Rp 10.000</option>
                            <option value="140 Diamond - Rp 20.000">140 Diamond - Rp 20.000</option>
                            <option value="210 Diamond - Rp 30.000">210 Diamond - Rp 30.000</option>
                            <option value="355 Diamond - Rp 50.000">355 Diamond - Rp 50.000</option>
                            <option value="720 Diamond - Rp 100.000">720 Diamond - Rp 100.000</option>
                            <option value="1450 Diamond - Rp 200.000">1450 Diamond - Rp 200.000</option>
                            <option value="2180 Diamond - Rp 300.000">2180 Diamond - Rp 300.000</option>
                            <option value="3640 Diamond - Rp 500.000">3640 Diamond - Rp 500.000</option>
                            <option value="7290 Diamond - Rp 1.000.000">7290 Diamond - Rp 1.000.000</option>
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
                        💎 Beli Diamond Sekarang
                    </button>
                </form>
            </div>

            <!-- Game Info -->
            <div class="form-container" style="margin-top: 2rem;">
                <h3 style="color: var(--dark-blue); margin-bottom: 1rem;">📋 Cara Top Up Free Fire</h3>
                <ol style="color: var(--gray); line-height: 1.8;">
                    <li>Masukkan Player ID Free Fire Anda</li>
                    <li>Pilih nominal Diamond yang diinginkan</li>
                    <li>Pilih metode pembayaran</li>
                    <li>Klik "Beli Diamond Sekarang" dan lakukan pembayaran</li>
                    <li>Diamond akan langsung masuk ke akun Anda dalam hitungan detik</li>
                </ol>
                <p style="color: var(--gray); margin-top: 1rem;">
                    <strong>Cara mencari Player ID:</strong><br>
                    Buka Free Fire → Klik avatar di pojok kiri atas → Player ID akan terlihat di bawah nama karakter
                </p>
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