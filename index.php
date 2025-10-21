<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MATARIKA Decoration - Wedding Decoration</title>
  <!-- Bootstrap 5.3.8 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">
  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Custom CSS -->
<link rel="stylesheet" href="assets/css/style.css">




</head>

<body>
  <!-- Loading Screen -->
  <div class="loading-screen" id="loadingScreen">
    <div class="loading-content">
      <div class="loading-logo">
        <div class="logo-text-loading">
          <span class="logo-main-text">MATARIKA</span>
          <span class="logo-sub-text">DECORATION</span>
        </div>
      </div>
      <div class="loading-spinner"></div>
    </div>
  </div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top custom-navbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#home">
      <!-- Logo dengan Gambar -->
      <div class="logo-container">
        <img src="assets/image/logo.png" alt="MATARIKA Decoration Logo" class="logo-image">
        <!-- Fallback text jika gambar tidak load -->
        <div class="logo-text-fallback">
          <span class="logo-main-text">MATARIKA</span>
          <span class="logo-sub-text">DECORATION</span>
        </div>
      </div>
      <!-- Tulisan di sebelah logo -->
      <div class="brand-text-container">
        <span class="brand-main-text">MATARIKA</span>
        <span class="brand-sub-text">DECORATION</span>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="#home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#services">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#catalog">Catalog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#about">About</a>
        </li>

        <!-- 🆕 Tambahan menu Testimoni -->
        <li class="nav-item">
          <a class="nav-link" href="#testimoni">Testimoni</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#contact">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>


  <!-- Hero Section -->
  <section id="home" class="hero-section">
    <div class="hero-overlay">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-8" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="hero-title">Creating Unforgettable Wedding Moments</h1>
            <p class="hero-subtitle">MATARIKA Decoration menghadirkan dekorasi pernikahan yang elegan dan memukau untuk
              hari spesial Anda.</p>
            <div class="hero-buttons">
              <a href="#contact" class="btn btn-primary-custom btn-lg me-3" data-aos="fade-right"
                data-aos-delay="300">Konsultasi Sekarang</a>
              <a href="#services" class="btn btn-secondary-custom btn-lg" data-aos="fade-left"
                data-aos-delay="300">Lihat Layanan</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="services-section">
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">Our Services</h2>
      <p class="section-subtitle text-center" data-aos="fade-up" data-aos-delay="200">Layanan lengkap untuk mewujudkan
        pernikahan impian Anda</p>
      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="card service-card shadow">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-heart"></i>
              </div>
              <h4 class="card-title">Dekorasi Pernikahan</h4>
              <p class="card-text">Kami menciptakan dekorasi pernikahan yang indah dan personal sesuai dengan tema dan
                impian Anda.</p>
              <a href="#" class="service-link">Selengkapnya <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
          <div class="card service-card shadow">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-couch"></i>
              </div>
              <h4 class="card-title">Pelaminan & Backdrop</h4>
              <p class="card-text">Desain pelaminan eksklusif dan backdrop yang memukau untuk menciptakan momen tak
                terlupakan.</p>
              <a href="#" class="service-link">Selengkapnya <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
          <div class="card service-card shadow">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-ring"></i>
              </div>
              <h4 class="card-title">Aksesoris Pernikahan</h4>
              <p class="card-text">Berbagai aksesoris dekoratif untuk melengkapi dan menyempurnakan dekorasi pernikahan
                Anda.</p>
              <a href="#" class="service-link">Selengkapnya <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Catalog Section -->
  <section id="catalog" class="catalog-section">
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">Premium Packages</h2>
      <p class="section-subtitle text-center" data-aos="fade-up" data-aos-delay="200">
        Pilihan dekorasi premium terbaik dari MATARIKA Decoration
      </p>

      <div class="row g-4 justify-content-center">

        <!-- Premium Package 1 -->
        <div class="col-md-6 col-lg-5" data-aos="fade-up" data-aos-delay="300">
          <div class="card service-card shadow text-center p-4">
            <div class="catalog-image mb-3">
              <img src=assets\image\premium.png alt="Premium Package"
                class="catalog-img">
            </div>
            <h4 class="card-title">Premium Package 1</h4>
            <p class="card-text">
              <strong>Artificial / Fresh Flowers</strong><br>
              Backdrop wooden 3 meter (dapat di-upgrade)<br>
              2 standing flowers<br>
              2 kursi tiffany / crossback<br>
              Inisial / costume<br>
              Karpet dan lighting<br>
              Termasuk jasa bongkar pasang<br>
              Open request theme color
            </p>
            <p class="card-text mt-3"><strong>Harga:</strong><br>
              Artificial: Rp 1.200.000<br>
              Fresh Start: Rp 3.500.000
            </p>
            <p class="card-text mt-3">
              <strong>FREE:</strong><br>
              Welcome sign acrylic<br>
              Sewa ring box
            </p>
          </div>
        </div>

        <!-- Korean Style Decor -->
        <div class="col-md-6 col-lg-5" data-aos="fade-up" data-aos-delay="400">
          <div class="card service-card shadow text-center p-4">
            <div class="catalog-image mb-3">
              <img src=assets\image\koreann.png alt="Korean Style Decor"
                class="catalog-img">
            </div>
            <h4 class="card-title">Korean Style Decor</h4>
            <p class="card-text">
              <strong>Artificial Flowers</strong><br>
              Arch & Isle<br>
              2 kursi tiffany / crossback<br>
              Inisial / costume (opsional)<br>
              Karpet dan lighting<br>
              Termasuk jasa bongkar pasang<br>
              Open request theme color
            </p>
            <p class="card-text mt-3"><strong>Harga:</strong><br>
              Rp 1.000.000
            </p>
            <p class="card-text mt-3">
              <strong>FREE:</strong><br>
              Welcome sign acrylic<br>
              Sewa ring box
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="about-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
          <h2 class="section-title text-start">About Us</h2>
          <p class="about-intro">MATARIKA Decoration telah dipercaya oleh ratusan pasangan untuk mewujudkan dekorasi
            pernikahan impian mereka.</p>

          <h3 class="about-subtitle">Mengapa Memilih Kami?</h3>
          <p class="about-text">Dengan pengalaman lebih dari 5 tahun di industri dekorasi pernikahan, kami memahami
            setiap detail yang membuat hari pernikahan Anda sempurna.</p>

          <div class="features-list">
            <div class="feature-item" data-aos="fade-right" data-aos-delay="200">
              <i class="fas fa-check-circle feature-icon"></i>
              <div>
                <h5>Desain Eksklusif</h5>
                <p>Kustomisasi sesuai tema dan kepribadian Anda</p>
              </div>
            </div>
            <div class="feature-item" data-aos="fade-right" data-aos-delay="300">
              <i class="fas fa-check-circle feature-icon"></i>
              <div>
                <h5>Bahan Berkualitas</h5>
                <p>Menggunakan material premium dan tahan lama</p>
              </div>
            </div>
            <div class="feature-item" data-aos="fade-right" data-aos-delay="400">
              <i class="fas fa-check-circle feature-icon"></i>
              <div>
                <h5>Tim Profesional</h5>
                <p>Berpengalaman dan penuh kreativitas</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <div class="about-image-container">
            <img src=assets\image\Matarika_Decoration_Logo_Design.png alt="Wedding Decoration"
              class="about-image">
            <div class="experience-badge" data-aos="zoom-in" data-aos-delay="500">
              <span class="years">5+</span>
              <span class="text">Tahun<br>Pengalaman</span>
            </div>
          </div>
        </div>
      </div>
      <div class="chart-container mt-5" data-aos="fade-up">
        <h3 class="text-center chart-title">Jumlah Customer</h3>
        <canvas id="customerChart"></canvas>
      </div>
    </div>
  </section>

<!-- Testimonial Section -->
<section id="testimoni" class="testimonial-section">
  <div class="container">
    <div class="row align-items-center">
      <!-- Kolom Kiri -->
      <div class="col-lg-5 mb-4 mb-lg-0">
        <h2 class="section-title">Tulis Testimoni Anda</h2>
        <p class="section-desc">
          Kami sangat menghargai masukan dan kesan Anda. Silakan tulis testimoni mengenai layanan dekorasi kami.
        </p>
      </div>

      <!-- Kolom Kanan (Form) -->
      <div class="col-lg-7">
        <form id="testimonialForm" class="testimonial-form" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
            </div>
            <div class="col-md-6">
              <select name="rating" class="form-control" required>
                <option value="" disabled selected>Pilih Rating</option>
                <option>⭐️⭐️⭐️⭐️⭐️ (Sangat Puas)</option>
                <option>⭐️⭐️⭐️⭐️ (Puas)</option>
                <option>⭐️⭐️⭐️ (Cukup)</option>
                <option>⭐️⭐️ (Kurang)</option>
                <option>⭐️ (Buruk)</option>
              </select>
            </div>
            <div class="col-12">
              <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan atau kesan Anda..." required></textarea>
            </div>
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-warning-custom">Kirim Testimoni</button>
            </div>
          </div>
        </form>

        <!-- ✅ Area tampil testimoni otomatis -->
      <!-- ✅ Area tampil testimoni otomatis -->
        <div class="testimonial-display mt-5">
          <h3 class="text-center mb-4 text-warning">💬 Testimoni Pelanggan</h3>
          <div id="testimonialList" class="testimonial-cards-container">
          <p class="text-center text-light">Memuat testimoni...</p>
        </div>

        <!-- ✅ Akhir area tampil testimoni -->
      </div>
    </div>
  </div>
</section>

  <!-- Contact Section -->
  <section id="contact" class="contact-section">
    <div class="container">
      <div class="contact-card" data-aos="fade-up">
        <div class="row">
          <!-- Kolom Kiri -->
          <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
            <h2 class="section-title text-start">Contact Us</h2>
            <p class="contact-subtitle">
              Konsultasikan kebutuhan dekorasi pernikahan Anda dengan tim kami.
            </p>

            <div class="contact-info">
              <div class="contact-item">
                <i class="fas fa-phone contact-icon"></i>
                <div>
                  <h5>Telepon</h5>
                  <p>+62 811-9140-712</p>
                </div>
              </div>
              <div class="contact-item">
                <i class="fas fa-envelope contact-icon"></i>
                <div>
                  <h5>DM Instagram</h5>
                  <p>@matarikadecoration</p>
                </div>
              </div>
              <div class="contact-item">
                <i class="fas fa-map-marker-alt contact-icon"></i>
                <div>
                  <h5>Alamat</h5>
                  <p>
                    <a href="https://maps.app.goo.gl/JqeYZvSywXSzPswb8" target="_blank" class="map-link">
                      Jl.Aster V N0.14 Blok BC, Kab. Tangerang
                    </a>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Kolom Kanan -->
          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
            <form class="contact-form">
              <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                  <input type="text" class="form-control custom-input" placeholder="Nama Lengkap" required />
                </div>
                <div class="col-md-6">
                  <input type="email" class="form-control custom-input" placeholder="Email" required />
                </div>
              </div>
              <div class="mb-3">
                <input type="text" class="form-control custom-input" placeholder="Subjek" required />
              </div>
              <div class="mb-4">
                <textarea class="form-control custom-textarea" rows="5" placeholder="Pesan" required></textarea>
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                  Kirim Pesan
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Footer -->
  <footer class="footer-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="footer-brand">
            <div class="logo-container">
              <img src=assets\image\logo.png alt="MATARIKA Decoration Logo"
                class="logo-image">
              <div class="logo-text-fallback">
                <span class="logo-main-text">MATARIKA</span>
                <span class="logo-sub-text">DECORATION</span>
              </div>
            </div>
            <div class="brand-text-container">
              <span class="brand-main-text">MATARIKA</span>
              <span class="brand-sub-text">DECORATION</span>
            </div>
          </div>
          <p class="footer-text">Spesialis dekorasi pernikahan yang menghadirkan keindahan dan kemewahan untuk hari
            spesial Anda.</p>
        </div>

        <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
          <h5 class="footer-title">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
          <h5 class="footer-title">Services</h5>
          <ul class="footer-links">
            <li><a href="#">Wedding Decoration</a></li>
            <li><a href="#">Pelaminan Design</a></li>
            <li><a href="#">Backdrop Custom</a></li>
            <li><a href="#">Wedding Accessories</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-4">
          <h5 class="footer-title">Connect With Us</h5>
          <div class="social-links">
            <a href="https://www.instagram.com/matarikadecoration?igsh=N2J1em16eXRjaDZn" class="social-link"
              target="_blank" rel="noopener noreferrer">
              <i class="fab fa-instagram"></i>
              <span>Instagram</span>
            </a>

            <a href="https://wa.link/1gerrv?fbclid=PAZXh0bgNhZW0CMTEAAacpA5uMwUhZCi-wTEsWjN5cVTv1NxaHk2DROB8-ZNcI-65gB1AhVwFggxbOiQ_aem_CmTasxLlPO5XhuYu4iObRg"
              class="social-link" target="_blank" rel="noopener noreferrer">
              <i class="fab fa-whatsapp"></i>
              <span>WhatsApp</span>
            </a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="row align-items-center">
          <div class="col-md-6">
            <p class="copyright">&copy; 2024 MATARIKA Decoration. All rights reserved.</p>
          </div>
          <div class="col-md-6 text-md-end">
            <div class="footer-bottom-links">
              <a href="#">Privacy Policy</a>
              <a href="#">Terms of Service</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <!-- Tambahkan Chart.js di sini -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Custom JS -->
  <script src=jsstyle.js defer></script>
  <script>
    // Loading Screen dan Transisi
    document.addEventListener('DOMContentLoaded', function () {
      // Inisialisasi AOS
      AOS.init({
        duration: 1000,
        once: true,
        offset: 100
      });

      // Loading screen
      const loadingScreen = document.getElementById('loadingScreen');

      // Simulasi loading
      setTimeout(() => {
        loadingScreen.classList.add('fade-out');

        // Hapus loading screen setelah animasi selesai
        setTimeout(() => {
          loadingScreen.style.display = 'none';
        }, 500);
      }, 2000);

      // Smooth scrolling untuk anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });

      // Navbar active state update
      function updateActiveNav() {
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');

        let current = '';
        sections.forEach(section => {
          const sectionTop = section.offsetTop;
          const sectionHeight = section.clientHeight;
          if (scrollY >= (sectionTop - 100)) {
            current = section.getAttribute('id');
          }
        });

        navLinks.forEach(link => {
          link.classList.remove('active');
          if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
          }
        });
      }

      window.addEventListener('scroll', updateActiveNav);


      // Add hover effects to service cards
      const serviceCards = document.querySelectorAll('.service-card');
      serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function () {
          this.style.transform = 'translateY(-10px) scale(1.02)';
        });

        card.addEventListener('mouseleave', function () {
          this.style.transform = 'translateY(0) scale(1)';
        });
      });

      // Parallax effect untuk hero section
      window.addEventListener('scroll', function () {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section');
        if (hero) {
          hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
      });
    });

    // Refresh page dengan smooth transition
    window.addEventListener('beforeunload', function () {
      document.body.style.opacity = '0';
      document.body.style.transition = 'opacity 0.3s ease-in-out';
    });

    // Handle page refresh
    if (performance.navigation.type === performance.navigation.TYPE_RELOAD) {
      document.body.style.animation = 'none';
      setTimeout(() => {
        document.body.style.animation = 'fadeIn 1s ease-in-out forwards';
      }, 100);
    }
  </script>
</body>

</html>