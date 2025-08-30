<link rel="stylesheet" href="style/navigasi.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">

<header>
    <nav>
        <a href="index.php" class="logo">AutoVibe</a>
        
        <!-- Hamburger menu untuk mobile -->
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <ul class="nav-menu" id="nav-menu">
            <li><a href="index.php" class="nav-link">Beranda</a></li>
            <li><a href="pendaftaran.php" class="nav-link">Pendaftaran</a></li>
            <li><a href="layanan.php" class="nav-link">Layanan</a></li>
            <li><a href="kontak.php" class="nav-link">Kontak</a></li>
            <li><a href="apa.php" class="nav-link">Data Pesanan</a></li>
        </ul>
    </nav>
</header>

<script>
// JavaScript untuk toggle menu mobile
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Close menu when clicking on a link
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }
});
</script>