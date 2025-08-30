<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoCare - Layanan Mobil</title>
    <?php include 'navigasi.php';
    include 'tong.php';?>
    <link rel="stylesheet" href="style/layanan.css">
</head>
<body>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <h1>Layanan Mobil Terpercaya</h1>
        <p>Perawatan dan perbaikan mobil dengan teknisi berpengalaman dan harga terjangkau</p>
        <a href="#layanan" class="cta-button">Lihat Layanan</a>
    </section>

    <!-- Services Section -->
    <section class="services" id="layanan">
        <div class="container">
            <div class="section-title">
                <h2>Layanan Kami</h2>
                <p>Berbagai layanan perawatan dan perbaikan mobil berkualitas</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🔧</div>
                    <h3>Service Rutin</h3>
                    <p>Perawatan berkala untuk menjaga performa kendaraan</p>
                    <div class="service-price">Rp 150.000</div>
                    <ul class="service-features">
                        <li>Ganti oli mesin</li>
                        <li>Cek sistem rem</li>
                        <li>Pemeriksaan umum</li>
                        <li>Tune up engine</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">🛠️</div>
                    <h3>Perbaikan Mesin</h3>
                    <p>Diagnosa dan perbaikan untuk semua kerusakan mesin</p>
                    <div class="service-price">Rp 500.000</div>
                    <ul class="service-features">
                        <li>Diagnosa dengan scanner</li>
                        <li>Overhaul mesin</li>
                        <li>Perbaikan sistem injeksi</li>
                        <li>Garansi 6 bulan</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">❄️</div>
                    <h3>Service AC</h3>
                    <p>Perawatan sistem AC untuk kenyamanan berkendara</p>
                    <div class="service-price">Rp 250.000</div>
                    <ul class="service-features">
                        <li>Isi freon AC</li>
                        <li>Bersih evaporator</li>
                        <li>Ganti filter kabin</li>
                        <li>Perbaikan kompressor</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">🚗</div>
                    <h3>Body Repair</h3>
                    <p>Perbaikan dan pengecatan body mobil</p>
                    <div class="service-price">Rp 300.000</div>
                    <ul class="service-features">
                        <li>Perbaikan penyok</li>
                        <li>Pengecatan profesional</li>
                        <li>Poles dan coating</li>
                        <li>Interior cleaning</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="why-choose">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Pilih Kami?</h2>
                <p>Keunggulan layanan yang kami berikan</p>
            </div>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">👨‍🔧</div>
                    <h3>Teknisi Berpengalaman</h3>
                    <p>Tim teknisi profesional dengan pengalaman lebih dari 10 tahun</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✅</div>
                    <h3>Garansi Resmi</h3>
                    <p>Semua pekerjaan dilindungi garansi resmi hingga 12 bulan</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">💰</div>
                    <h3>Harga Transparan</h3>
                    <p>Tidak ada biaya tersembunyi, estimasi harga yang jelas</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🔧</div>
                    <h3>Peralatan Modern</h3>
                    <p>Menggunakan peralatan terkini untuk hasil optimal</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="harga">
        <div class="container">
            <div class="section-title">
                <h2>Paket Layanan</h2>
                <p>Pilih paket sesuai kebutuhan kendaraan Anda</p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Paket Basic</h3>
                        <div class="price">Rp 299K</div>
                        <div class="period">per service</div>
                    </div>
                    <div class="pricing-body">
                        <ul class="pricing-features">
                            <li>Ganti oli mesin + filter</li>
                            <li>Cek sistem rem</li>
                            <li>Pemeriksaan umum</li>
                            <li>Cek tekanan ban</li>
                        </ul>
                        <a href="#kontak" class="pricing-button">Pilih Paket</a>
                    </div>
                </div>
                <div class="pricing-card featured">
                    <div class="pricing-header">
                        <h3>Paket Premium</h3>
                        <div class="price">Rp 599K</div>
                        <div class="period">per service</div>
                    </div>
                    <div class="pricing-body">
                        <ul class="pricing-features">
                            <li>Semua fitur Basic</li>
                            <li>Tune up lengkap</li>
                            <li>Service AC mobil</li>
                            <li>Diagnosa komputer</li>
                            <li>Garansi 6 bulan</li>
                        </ul>
                        <a href="#kontak" class="pricing-button">Pilih Paket</a>
                    </div>
                </div>
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Paket Ultimate</h3>
                        <div class="price">Rp 999K</div>
                        <div class="period">per service</div>
                    </div>
                    <div class="pricing-body">
                        <ul class="pricing-features">
                            <li>Semua fitur Premium</li>
                            <li>Overhaul ringan</li>
                            <li>Coating body</li>
                            <li>Interior detailing</li>
                            <li>Garansi 12 bulan</li>
                        </ul>
                        <a href="#kontak" class="pricing-button">Pilih Paket</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>AutoVibe</h3>
                    <p>Layanan perawatan dan perbaikan mobil terpercaya dengan teknisi berpengalaman dan peralatan modern.</p>
                </div>
                <div class="footer-section">
                    <h3>Layanan</h3>
                    <ul>
                        <li><a href="#layanan">Service Rutin</a></li>
                        <li><a href="#layanan">Perbaikan Mesin</a></li>
                        <li><a href="#layanan">Service AC</a></li>
                        <li><a href="#layanan">Body Repair</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <ul>
                        <li>📍 Jl. Sudirman No. 123</li>
                        <li>📞 (021) 565-0123</li>
                        <li>📧 info@AutoVibe.com</li>
                        <li>🕒 08:00 - 17:00 WIB</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 AutoVibe. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>
</body>
</html>