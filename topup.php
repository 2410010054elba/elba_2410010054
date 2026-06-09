<?php
$success_message = '';
$error_message = '';

if ($_POST) {
    $game = $_POST['game'] ?? '';
    $player_id = $_POST['player_id'] ?? '';
    $nominal = $_POST['nominal'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    if ($game && $player_id && $nominal && $payment_method) {
        $success_message = "Transaksi berhasil! Top up {$nominal} untuk {$game} dengan ID {$player_id} telah diproses. Pembayaran via {$payment_method}.";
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
    <title>Top Up Game - ELBASTORE</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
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

    <section class="games-section">
        <div class="container">
            <h2 class="section-title">Top Up Game</h2>
            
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
                <form method="POST" action="topup.php" id="topupForm">
                    <div class="form-group">
                        <label for="game">Pilih Game</label>
                        <select class="form-control" id="game" name="game" required onchange="updateNominals()">
                            <option value="">-- Pilih Game --</option>
                            <option value="Mobile Legends">Mobile Legends (Diamond)</option>
                            <option value="Free Fire">Free Fire (Diamond)</option>
                            <option value="Valorant">Valorant (VP)</option>
                            <option value="Genshin Impact">Genshin Impact (Genesis Crystal)</option>
                            <option value="PUBG Mobile">PUBG Mobile (UC)</option>
                            <option value="Call of Duty Mobile">Call of Duty Mobile (CP)</option>
                            <option value="Arena of Valor">Arena of Valor (Voucher)</option>
                            <option value="Honor of Kings">Honor of Kings (Token)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="player_id">ID Pemain</label>
                        <input type="text" class="form-control" id="player_id" name="player_id" 
                               placeholder="Masukkan ID pemain Anda" required>
                        <small style="color: var(--gray); font-size: 0.9rem;">
                            Pastikan ID pemain yang Anda masukkan sudah benar
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Pilih Nominal</label>
                        <select class="form-control" id="nominal" name="nominal" required>
                            <option value="">-- Pilih Game Terlebih Dahulu --</option>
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
                        🛒 Beli Sekarang
                    </button>
                </form>
            </div>

            <div class="games-grid" style="margin-top: 3rem;">
                <div class="game-card">
                    <div class="game-logo">💎</div>
                    <h3>Proses Instan</h3>
                    <p>Top up langsung masuk ke akun game Anda dalam hitungan detik</p>
                </div>
                <div class="game-card">
                    <div class="game-logo">🔒</div>
                    <h3>Keamanan Terjamin</h3>
                    <p>Data dan transaksi Anda dilindungi dengan enkripsi tingkat tinggi</p>
                </div>
                <div class="game-card">
                    <div class="game-logo">💰</div>
                    <h3>Harga Terbaik</h3>
                    <p>Dapatkan harga termurah dengan berbagai promo menarik setiap hari</p>
                </div>
            </div>
        </div>
    </section>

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