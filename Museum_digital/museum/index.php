<!DOCTYPE html>
<html lang="id">
<head></head>
  
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Museum Virtual</title>
  
  <style>
    /* Reset dan dasar */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Georgia, serif;
    }

    body {
      background: #fff;
      color: #3a2200;
      line-height: 1.6;
    }

    a {
      text-decoration: none;
      color: #3a2200;
    }

    /* Header */
    header {
      background: #d8d8d8;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .logo {
      font-weight: bold;
      font-size: 24px;
      color: #b18e21;
      font-family: "Georgia", serif;
    }

    .logo .highlight {
      font-weight: 900;
      font-size: 14px;
      display: block;
      color: #c19a2f;
      letter-spacing: 1.5px;
      margin-top: 2px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    nav ul li a {
      font-weight: 600;
      font-family: 'Times New Roman', serif;
    }

    nav ul li a:hover {
      color: #b18e21;
    }

    /* Section Home */
    .home {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 60px 30px;
      gap: 30px;
    }

    .home-text {
      flex: 1;
    }

    .home-text h1 {
      font-size: 36px;
      color: #b18e21;
      margin-bottom: 10px;
    }

    .home-text p {
      font-size: 18px;
      font-family: Georgia, serif;
      margin-bottom: 20px;
    }

    .btn-get-started {
      background: #edb541;
      padding: 12px 25px;
      color: #fff;
      font-weight: 700;
      border-radius: 25px;
      border: none;
      cursor: pointer;
      font-family: 'Georgia', serif;
      transition: background 0.3s ease;
    }

    .btn-get-started:hover {
      background: #d19c28;
    }

    .home-image {
      flex: 1;
      max-width: 500px;
    }

    .home-image img {
      width: 100%;
      height: auto;
    }

    /* About Section */
    .about {
      background: linear-gradient(135deg, #737373, #D9D9D9);
      color: #1d1d1d;
      padding: 50px 30px;
      font-family: Georgia, serif;
    }

    .about h2 {
      font-size: 28px;
      font-weight: 700;
      color: #CA9D35;
      margin-bottom: 20px;
    }

    .about p {
      margin-bottom: 20px;
      font-size: 16px;
      line-height: 1.8;
    }

    .developed-by {
      text-align: center;
      margin-top: 30px;
      font-weight: 700;
    }

    .developer-box {
      background: #fff;
      color: #3a2200;
      padding: 15px 25px;
      max-width: 250px;
      margin: 15px auto 0 auto;
      font-weight: 700;
      border-radius: 8px;
      box-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
      font-family: Georgia, serif;
    }

    /* Contact Section */
    .contact {
      background: linear-gradient(135deg, #99630e, #b18e21);
      color: #1d1d1d;
      padding: 40px 30px;
      font-family: Georgia, serif;
    }

    .contact h3 {
      font-size: 24px;
      font-weight: 700;
      color: #CA9D35;
      margin-bottom: 15px;
    }

    .contact p {
      font-size: 16px;
      margin-bottom: 30px;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-bottom: 15px;
    }

    .social-icons a {
      color: #1d1d1d;
      font-size: 24px;
      transition: color 0.3s;
    }

    .social-icons a:hover {
      color: #d4a72c;
    }

    /* Footer */
    footer {
      text-align: center;
      font-family: 'Georgia', serif;
      color: #1d1d1d;
      margin-bottom: 20px;
    }

    footer a {
      color: #3a2200;
      font-weight: 700;
      text-decoration: underline;
    }

    footer a:hover {
      color: #b18e21;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .home {
        flex-direction: column;
        gap: 40px;
      }

      .home-image {
        max-width: 100%;
      }

      nav ul {
        gap: 15px;
      }
    }
  </style>
  <!-- Icons CDN (FontAwesome) -->
  <script src="https://kit.fontawesome.com/a81368914c.js" crossorigin="anonymous"></script>
</head>
<body>
  <header>
    <div class="logo">
      Museum
      <span class="highlight">VIRTUAL</span>
    </div>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#about-section">About</a></li>
        <li><a href="#contact-section">Contact</a></li>
      </ul>
    </nav>
  </header>

  <section class="home" id="home">
    <div class="home-text">
      <h1>Museum</h1>
      <p>"Jelajahi Sejarah dan Budaya di Ujung Jari Anda:<br>
      Museum Virtual Membawa Anda ke Dunia Koleksi dan Pameran Virtual."</p>
      <a class="btn-get-started" href="login.html" >Get Stated</a>
    </div>
    <div class="home-image">
      <img src="imgdasboard.png" alt="Museum Virtual Illustration" />
    </div>
  </section>

  <section class="about" id="about-section">
    <h2>About</h2>
    <p>Kami percaya bahwa sejarah dan budaya adalah warisan berharga yang harus dilestarikan dan mudah diakses oleh semua orang. Inilah alasan kami menghadirkan aplikasi museum digital, yang dirancang menjadi pintu gerbang menuju berbagai koleksi artefak, foto, video, dan pameran interaktif, semuanya hanya dalam genggaman Anda.</p>
    <p>Kami berdedikasi untuk memperkaya wawasan masyarakat tentang sejarah dan budaya, serta menjadi mitra Anda dalam perjalanan edukasi. Aplikasi museum kami dirancang dengan antarmuka ramah pengguna, fitur pencarian modern, dan konten yang selalu diperbarui untuk menginspirasi serta memberdayakan semua pengunjung digital kami.</p>
    <div class="developed-by">Di Kembangkan Oleh :</div>
    <div class="developer-box">SMK Prakarya Internasional</div>
  </section>

  <section class="contact" id="contact-section">
    <h3>Contact</h3>
    <p><strong>Alamat</strong><br>Jl.Inhoftank</p>
    <div class="social-icons">
      <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
      <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
      <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
    </div>
    <footer>
      Made With <a href="#">SMK PI</a> 2025
    </footer>
  </section>
</body>
</html>