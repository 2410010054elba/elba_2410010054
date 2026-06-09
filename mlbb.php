<?php
$success_message = '';
$error_message = '';

if ($_POST) {
    $player_id = $_POST['player_id'] ?? '';
    $nominal = $_POST['nominal'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    if ($player_id && $nominal && $payment_method) {
        // Simulasi proses pembayaran berhasil
        $success_message = "Transaksi berhasil! Top up {$nominal} untuk Mobile Legends dengan ID {$player_id} telah diproses. Pembayaran via {$payment_method}.";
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
    <title>Top Up Mobile Legends - ELBASTORE</title>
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
            <h1>🎮 Top Up Mobile Legends</h1>
            <p>Beli Diamond Mobile Legends dengan harga termurah dan proses instan!</p>
        </div>
    </section>

    <!-- Top Up Section -->
    <section class="games-section">
        <div class="container">
            <h2 class="section-title">Top Up Diamond Mobile Legends</h2>
            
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
                <form method="POST" action="mlbb.php" id="mlbbForm">
                    <div class="form-group">
                        <label for="player_id">User ID & Zone ID</label>
                        <div style="display: flex; gap: 1rem;">
                            <input type="text" class="form-control" id="user_id" name="user_id" 
                                   placeholder="User ID" required style="flex: 2;">
                            <input type="text" class="form-control" id="zone_id" name="zone_id" 
                                   placeholder="Zone ID" required style="flex: 1;">
                        </div>
                        <small style="color: var(--gray); font-size: 0.9rem;">
                            Masukkan User ID dan Zone ID Mobile Legends Anda. Contoh: 123456789 (1234)
                        </small>
                        <input type="hidden" name="player_id" id="player_id">
                    </div>

                    <div class="form-group">
                        <label for="nominal">Pilih Nominal Diamond</label>
                        <select class="form-control" id="nominal" name="nominal" required>
                            <option value="">-- Pilih Nominal Diamond --</option>
                            <option value="86 Diamond - Rp 20.000">86 Diamond - Rp 20.000</option>
                            <option value="172 Diamond - Rp 40.000">172 Diamond - Rp 40.000</option>
                            <option value="257 Diamond - Rp 60.000">257 Diamond - Rp 60.000</option>
                            <option value="429 Diamond - Rp 100.000">429 Diamond - Rp 100.000</option>
                            <option value="878 Diamond - Rp 200.000">878 Diamond - Rp 200.000</option>
                            <option value="1159 Diamond - Rp 250.000">1159 Diamond - Rp 250.000</option>
                            <option value="2195 Diamond - Rp 500.000">2195 Diamond - Rp 500.000</option>
                            <option value="4830 Diamond - Rp 1.000.000">4830 Diamond - Rp 1.000.000</option>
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
                <h3 style="color: var(--dark-blue); margin-bottom: 1rem;">📋 Cara Top Up Mobile Legends</h3>
                <ol style="color: var(--gray); line-height: 1.8;">
                    <li>Masukkan User ID dan Zone ID Mobile Legends Anda</li>
                    <li>Pilih nominal Diamond yang diinginkan</li>
                    <li>Pilih metode pembayaran</li>
                    <li>Klik "Beli Diamond Sekarang" dan lakukan pembayaran</li>
                    <li>Diamond akan langsung masuk ke akun Anda dalam hitungan detik</li>
                </ol>
                <p style="color: var(--gray); margin-top: 1rem;">
                    <strong>Cara mencari User ID & Zone ID:</strong><br>
                    Buka Mobile Legends → Klik profil di pojok kiri atas → User ID dan Zone ID akan terlihat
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
    <script>
        // Combine User ID and Zone ID
        document.getElementById('mlbbForm').addEventListener('submit', function(e) {
            const userId = document.getElementById('user_id').value;
            const zoneId = document.getElementById('zone_id').value;
            document.getElementById('player_id').value = userId + ' (' + zoneId + ')';
        });
    </script>
</body>

</html>