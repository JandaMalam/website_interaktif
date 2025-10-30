<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Interaktif</title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://unpkg.com/scrollreveal"></script>
  <style>
    /* === ✨ TAMBAHAN STYLING KHUSUS UNTUK UPDATE FUTURISTIK === */

    /* 🌌 Navbar transparan futuristik */
    .navbar {
      background: rgba(15, 23, 42, 0.6);
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.4);
      transition: background 0.4s ease, box-shadow 0.4s ease;
    }
    .navbar.scrolled {
      background: rgba(15, 23, 42, 0.95);
      box-shadow: 0 6px 20px rgba(0,0,0,0.5);
    }

    /* ✨ Hero Section */
    .hero {
      text-align: center;
      padding: 100px 20px 80px;
      background: linear-gradient(135deg, #0f172a, #1e293b, #312e81);
      color: #fff;
      position: relative;
      overflow: hidden;
    }
    .hero h1 {
      font-size: 38px;
      text-shadow: 0 0 12px #00e5ff;
      margin-bottom: 12px;
    }
    .hero p {
      color: #cbd5e1;
      font-size: 18px;
      margin-bottom: 20px;
    }
    .hero .cta-btn {
      background: linear-gradient(90deg, #00e5ff, #4f46e5);
      color: #fff;
      padding: 12px 28px;
      border-radius: 8px;
      font-weight: bold;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hero .cta-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px #00e5ff;
    }

    /* 💫 Logo Brand Showcase */
    .brand-showcase {
      display: flex;
      overflow: hidden;
      white-space: nowrap;
      padding: 40px 0;
      background: rgba(255,255,255,0.03);
      border-top: 1px solid rgba(255,255,255,0.05);
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .brand-track {
      display: inline-flex;
      animation: slideLeft 20s linear infinite;
      gap: 80px;
    }
    .brand-track img {
      height: 50px;
      opacity: 0.8;
      transition: opacity 0.3s ease, transform 0.3s ease;
    }
    .brand-track img:hover {
      opacity: 1;
      transform: scale(1.1);
    }
    @keyframes slideLeft {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* 🧠 Tentang Website */
    .about-site {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      padding: 80px 20px;
      max-width: 1100px;
      margin: auto;
      gap: 40px;
    }
    .about-text {
      flex: 1 1 450px;
    }
    .about-text h2 {
      color: #a5b4fc;
      font-size: 28px;
      margin-bottom: 15px;
    }
    .about-text p {
      color: #cbd5e1;
      font-size: 16px;
      line-height: 1.7;
    }
    .about-image {
      flex: 1 1 400px;
      text-align: center;
    }
    .about-image img {
      max-width: 90%;
      border-radius: 16px;
      box-shadow: 0 0 25px rgba(79,70,229,0.4);
    }

    /* 🌠 Responsif */
    @media (max-width: 768px) {
      .about-site { flex-direction: column; text-align: center; }
      .brand-track img { height: 40px; }
      .hero h1 { font-size: 30px; }
    }
  </style>
</head>

<body>

  <!-- 🧭 NAVBAR -->
  <nav class="navbar">
    <div class="container">
      <a href="#" class="logo">
        <img src="https://via.placeholder.com/150x80?text=LOGO" alt="Logo Website">
      </a>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Beranda</a></li>
        <li><a href="about.php">Tentang</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="login.php">Login</a></li>
      </ul>
    </div>
  </nav>

  <!-- 🚀 HERO SECTION -->
  <section class="hero fade-slide delay-1">
    <h1>🚀 Selamat Datang di Dunia Interaktif</h1>
    <p>Website futuristik hasil kolaborasi <strong>Angga × Reply</strong> — menghadirkan pengalaman digital penuh energi & elegan ✨</p>
    <a href="blog.php" class="cta-btn">Jelajahi Sekarang</a>
  </section>

  <!-- 💎 BRAND SHOWCASE -->
  <div class="brand-showcase fade-slide delay-2">
    <div class="brand-track">
      <img src="uploads/brands/brand1.png" alt="Lamborghini">
      <img src="uploads/brands/brand2.png" alt="Louis Vuitton">
      <img src="uploads/brands/brand3.png" alt="Balenciaga">
      <img src="https://via.placeholder.com/" alt="Brand 4">
      <img src="https://via.placeholder.com/" alt="Brand 5">
      <img src="https://via.placeholder.com/" alt="Brand 6">
      <!-- duplikat agar efek loop terus berjalan -->
      <img src="uploads/brands/brand1.png" alt="Lamborghini">
      <img src="https://via.placeholder.com/" alt="Brand 2">
      <img src="https://via.placeholder.com/" alt="Brand 3">
      <img src="https://via.placeholder.com/" alt="Brand 4">
    </div>
  </div>

  <!-- 💡 TENTANG WEBSITE -->
  <section class="about-site fade-slide delay-3">
    <div class="about-text">
      <h2>Tentang Website Ini</h2>
      <p>
        Website ini adalah bentuk nyata dari imajinasi dan inovasi digital.  
        Dibangun dengan tema futuristik yang menonjolkan efek glow, transparansi, dan kenyamanan visual.  
        Semua elemen dikembangkan agar fleksibel dan efisien dalam setiap update berikutnya ⚙️
      </p>
    </div>
    <div class="about-image">
      <img src="https://via.placeholder.com/500x300?text=Ilustrasi+Website" alt="Tentang Website">
    </div>
  </section>

  <!-- 📰 BLOG PREVIEW (masih sama seperti sebelumnya) -->
  <section class="blog-main container fade-slide delay-4">
    <div class="blog-grid">
      <div class="blog-card">
        <div class="blog-thumb">
          <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=60" alt="Artikel Pertama">
        </div>
        <div class="blog-body">
          <h3>Artikel Pertama</h3>
          <p>Contoh konten artikel singkat. Nantinya ini akan terisi otomatis dari database 🗄️</p>
          <div class="meta">
            <span>Diposting: 23 Sept 2025</span>
          </div>
        </div>
      </div>

      <div class="blog-card">
        <div class="blog-thumb">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=60" alt="Artikel Kedua">
        </div>
        <div class="blog-body">
          <h3>Artikel Kedua</h3>
          <p>Konten artikel berikutnya bisa dikategorikan sesuai update database terbaru 📂</p>
          <div class="meta">
            <span>Diposting: 24 Sept 2025</span>
          </div>
        </div>
      </div>

      <div class="blog-card">
        <div class="blog-thumb">
          <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=900&q=60" alt="Artikel Ketiga">
        </div>
        <div class="blog-body">
          <h3>Artikel Ketiga</h3>
          <p>Semua artikel tampil dengan gaya futuristik elegan dan efek glowing 🌐</p>
          <div class="meta">
            <span>Diposting: 25 Sept 2025</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ⚫ FOOTER -->
  <footer class="footer fade-slide delay-4">
    <div class="container">
      <p>© <?= date('Y'); ?> Website Interaktif | Designed by <strong>Angga × Reply</strong> ⚡</p>
    </div>
  </footer>

  <!-- ✨ SCROLL REVEAL + NAVBAR SCROLL DETECTION -->
  <script>
    ScrollReveal().reveal('.fade-slide', {
      duration: 1200,
      distance: '60px',
      easing: 'ease-out',
      origin: 'bottom',
      interval: 150
    });

    // navbar effect on scroll
    window.addEventListener('scroll', () => {
      const nav = document.querySelector('.navbar');
      if (window.scrollY > 50) nav.classList.add('scrolled');
      else nav.classList.remove('scrolled');
    });
  </script>
</body>
</html>