// =======================================================
// 🌟 Loading Screen, Animasi, dan Chart Dinamis
// =======================================================
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi AOS
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });

    // =========================
    // 🚀 Loading Screen
    // =========================
    const loadingScreen = document.getElementById('loadingScreen');
    setTimeout(() => {
        loadingScreen.classList.add('fade-out');
        setTimeout(() => {
            loadingScreen.style.display = 'none';
        }, 500);
    }, 2000);

    // =========================
    // 🌊 Smooth Scrolling
    // =========================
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

    // =========================
    // 🧭 Navbar Active State
    // =========================
    function updateActiveNav() {
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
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
    
// Auto scroll untuk slider testimoni
const slider = document.querySelector('.testimoni-slider');
if (slider) {
  let scrollAmount = 0;
  setInterval(() => {
    scrollAmount += 350;
    if (scrollAmount >= slider.scrollWidth - slider.clientWidth) {
      scrollAmount = 0;
    }
    slider.scrollTo({
      left: scrollAmount,
      behavior: "smooth"
    });
  }, 3000);
}

// ===============================
// Fungsi ambil & tampilkan testimoni (dengan animasi fade)
// ===============================
function loadTestimonials() {
  const container = document.getElementById("testimonialList");

  // Tambahkan kelas fade-out agar efek menghilang halus
  container.classList.add("fade-out");

  fetch("get_testimoni.php")
    .then(response => response.json())
    .then(data => {
      // Setelah sedikit delay agar fade-out selesai
      setTimeout(() => {
        container.innerHTML = "";

        if (data.length === 0) {
          container.innerHTML = "<p class='text-center text-light'>Belum ada testimoni.</p>";
        } else {
          data.forEach((item, index) => {
            const card = document.createElement("div");
            card.classList.add("testimonial-card");
            card.setAttribute("data-aos", "fade-up");
            card.setAttribute("data-aos-delay", `${index * 100}`);
            card.innerHTML = `
              <h5>${item.nama}</h5>
              <p class="testimonial-rating">${item.rating}</p>
              <p>"${item.pesan}"</p>
              <small class="text-muted">${new Date(item.tanggal).toLocaleString()}</small>
            `;
            container.appendChild(card);
          });
        }

        // Hapus fade-out dan tambahkan fade-in agar muncul halus
        container.classList.remove("fade-out");
        container.classList.add("fade-in");

        // Hapus class fade-in setelah animasi selesai (biar bisa dipakai lagi nanti)
        setTimeout(() => container.classList.remove("fade-in"), 500);
      }, 300); // delay agar efek transisi mulus
    })
    .catch(error => console.error("⚠️ Gagal memuat testimoni:", error));
}

// ===============================
// Jalankan otomatis saat halaman dibuka
// ===============================
console.log("✅ Memuat testimoni pertama kali...");
loadTestimonials(); // tampil langsung tanpa menunggu interval

setInterval(() => {
  console.log("⏳ Memuat ulang testimoni...");
  loadTestimonials();
}, 5000); // ganti ke 5000 biar tidak terlalu sering (5 detik)



// ===============================
// Kirim testimoni tanpa reload halaman
// ===============================
document.getElementById("testimonialForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch("send.php", {
    method: "POST",
    body: formData
  })
    .then(response => response.text())
    .then(result => {
      if (result.trim() === "success") {
        alert("✅ Testimoni berhasil dikirim!");
        this.reset();
        loadTestimonials(); // langsung refresh data
      } else {
        alert("❌ Gagal mengirim testimoni. Silakan coba lagi.");
      }
    })
    .catch(error => console.error("Error:", error));
});



// =========================
// 📬 Contact Form (Versi Aman & Dinamis)
// =========================
const contactForm = document.querySelector('.contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
        e.preventDefault();

        // Ambil data berdasarkan placeholder
        const nama   = contactForm.querySelector('input[placeholder="Nama Lengkap"]').value.trim();
        const email  = contactForm.querySelector('input[placeholder="Email"]').value.trim();
        const subjek = contactForm.querySelector('input[placeholder="Subjek"]').value.trim();
        const pesan  = contactForm.querySelector('textarea[placeholder="Pesan"]').value.trim();

        // Validasi manual
        if (!nama || !email || !subjek || !pesan) {
            alert("⚠️ Semua kolom wajib diisi!");
            return;
        }

        // Kirim data ke backend
        fetch('kirim_pesan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                nama: nama,
                email: email,
                subjek: subjek,
                pesan: pesan
            })
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.status === "success") contactForm.reset();
        })
        .catch(() => {
            alert("❌ Terjadi kesalahan saat mengirim pesan. Coba lagi nanti.");
        });
    });
}


    // =========================
    // 💫 Service Card Hover
    // =========================
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-10px) scale(1.02)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0) scale(1)';
        });
    });

    // =========================
    // 🌄 Parallax Hero Section
    // =========================
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section');
        if (hero) {
            hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });

    /* =======================================================
   📊 Chart.js - Line Chart Jumlah Customer (About Section)
======================================================== */
const chartCanvas = document.getElementById('customerChart');

if (chartCanvas) {
    fetch('get_chart_data.php') // ambil data dari PHP
        .then(response => response.json())
        .then(data => {
            const years = data.years;
            const customers = data.customers;

            new Chart(chartCanvas, {
                type: 'line',
                data: {
                    labels: years,
                    datasets: [{
                        label: 'Jumlah Customer',
                        data: customers,
                        borderColor: '#FFD700',
                        backgroundColor: 'rgba(255, 215, 0, 0.2)',
                        borderWidth: 2,
                        tension: 0.4,
                        pointBackgroundColor: '#FFD700',
                        fill: true
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            labels: { color: '#FFD700' }
                        },
                        title: {
                            display: true,
                            text: 'Jumlah Customer',
                            color: '#FFD700',
                            font: { size: 16, weight: 'bold' }
                        }
                    },
                    scales: {
                        x: { ticks: { color: '#FFD700' } },
                        y: { ticks: { color: '#FFD700' } }
                    }
                }
            });
        })
        .catch(error => console.error('Gagal memuat data chart:', error));
}

}); // DOMContentLoaded END


// =======================================================
// 🔄 Smooth Page Reload Transition
// =======================================================
window.addEventListener('beforeunload', function() {
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.3s ease-in-out';
});

if (performance.navigation.type === performance.navigation.TYPE_RELOAD) {
    document.body.style.animation = 'none';
    setTimeout(() => {
        document.body.style.animation = 'fadeIn 1s ease-in-out forwards';
    }, 100);
}
