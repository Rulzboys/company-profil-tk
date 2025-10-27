<?php
require_once __DIR__ . '/includes/config.php'; include 'includes/header.php'; ?>


  <style>
    /* Custom Animations */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }

    .animate-fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
    .animate-float { animation: float 3s ease-in-out infinite; }
    .animate-slide-in-left { animation: slideInLeft 0.8s ease-out forwards; }
    .animate-slide-in-right { animation: slideInRight 0.8s ease-out forwards; }
    .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
.animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }

/* INI KODE BARU UNTUK BROSUR - TAMBAHKAN DI SINI */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes scaleIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}

.brosur-modal {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(0, 0, 0, 0.75);
  backdrop-filter: blur(4px);
  animation: fadeIn 0.3s ease-out;
}

.brosur-modal.hidden {
  display: none;
}

.brosur-content {
  position: relative;
  width: auto;
  height: 95vh;
  background: white;
  border-radius: 20px;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
  overflow: hidden;
  animation: scaleIn 0.3s ease-out;
  display: flex;
  align-items: center;
  justify-content: center;
}

.brosur-close {
  position: absolute;
  top: 0.5rem;
  right: 0.5rem;
  z-index: 10;
  width: 2rem;
  height: 2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.95);
  border-radius: 50%;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  border: 1px solid rgba(0, 0, 0, 0.1);
  font-size: 1rem;
}

.brosur-close:hover {
  background: white;
  transform: scale(1.1) rotate(90deg);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.brosur-image-container {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.brosur-image {
  height: 100%;
  width: auto;
  max-width: 100%;
  display: block;
  object-fit: contain;
}

@media (max-width: 768px) {
  .brosur-content {
    max-width: 95vw;
    max-height: 95vh;
    border-radius: 16px;
  }

  .brosur-close {
    width: 2.5rem;
    height: 2.5rem;
    top: 0.5rem;
    right: 0.5rem;
  }
}
/* AKHIR KODE BARU */
    /* Full Width Video Hero Section */
    .video-hero {
      position: relative;
      width: 100vw;
      margin-left: calc(-50vw + 50%);
      height: 85vh;
      min-height: 600px;
      max-height: 900px;
      overflow: hidden;
    }

    .video-hero video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      width: auto;
      height: auto;
      transform: translate(-50%, -50%);
      object-fit: cover;
    }

    .video-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(34, 139, 34, 0.6) 100%);
      z-index: 1;
    }

    .video-content {
      position: relative;
      z-index: 2;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Gradient Text */
    .gradient-text {
      background: linear-gradient(90deg, #228B22, #FFD700);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Cards */
    .modern-card {
      background: white;
      border-radius: 24px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      transition: all 0.4s ease;
      overflow: hidden;
      position: relative;
      border: 1px solid rgba(34, 139, 34, 0.1);
    }

    .modern-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: linear-gradient(90deg, #228B22, #FFD700);
      transform: scaleX(0);
      transition: transform 0.4s ease;
    }

    .modern-card:hover::before {
      transform: scaleX(1);
    }

    .modern-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 60px rgba(34, 139, 34, 0.2);
      border-color: rgba(34, 139, 34, 0.3);
    }

    /* Stats */
    .stat-card {
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      border-radius: 20px;
      padding: 32px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
      transition: all 0.3s ease;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
      width: 70px;
      height: 70px;
      margin: 0 auto 20px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    /* Section Spacing */
    .section-spacing {
      padding: 5rem 1rem;
    }

    @media (max-width: 768px) {
      .section-spacing {
        padding: 3rem 1rem;
      }
      .video-hero {
        height: 70vh;
        min-height: 500px;
      }
    }

    /* Announcement Cards */
    .announcement-card {
      background: white;
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
      display: flex;
      gap: 24px;
      align-items: start;
      transition: all 0.3s ease;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .announcement-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 15px 45px rgba(34, 139, 34, 0.15);
      border-color: rgba(34, 139, 34, 0.2);
    }

    .announcement-icon {
      flex-shrink: 0;
      width: 72px;
      height: 72px;
      border-radius: 50%;
      overflow: hidden;
      background: linear-gradient(135deg, #f0fff0, #e0ffe0);
      padding: 4px;
      border: 2px solid rgba(34, 139, 34, 0.1);
    }

    .announcement-icon img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
    }

    /* Scroll animations */
    .scroll-reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }

    .scroll-reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    /* CTA Button Enhanced */
    .cta-btn {
      position: relative;
      overflow: hidden;
    }

    .cta-btn::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .cta-btn:hover::after {
      width: 300px;
      height: 300px;
    }

    /* Badge Style */
    .badge-modern {
      display: inline-flex;
      align-items: center;
      padding: 8px 20px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 1rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
  </style>
  <!-- INI KODE BARU - TAMBAHKAN DI SINI -->
  <!-- Brosur Modal -->
  <div id="brosurModal" class="brosur-modal">
    <div class="brosur-content">
      <button class="brosur-close" onclick="closeBrosur()" aria-label="Tutup brosur">
        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
      <div class="brosur-image-container">
        <img src="<?= asset('assets/img/Brosur.heic') ?>" alt="Brosur TK ISR Resinda" class="brosur-image">
      </div>
    </div>
  </div>
  <!-- AKHIR KODE BARU -->

  <!-- Full Width Video Hero Section -->
  <section class="video-hero">
    <video autoplay muted loop playsinline>
      <source src="<?= asset('assets/video/profil.mp4') ?>" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
    <div class="video-content">
      <div class="max-w-5xl mx-auto px-6 text-center text-white">
        <div class="animate-fade-in-up">
          <div class="badge-modern inline-flex items-center mb-6">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
            </svg>
            Terakreditasi A
          </div>
          
          <h1 class="text-5xl md:text-7xl lg:text-8xl font-extrabold mb-6 leading-tight tracking-tight">
            TK Ignatius Slamet Riyadi
          </h1>
          
          <p class="text-2xl md:text-4xl mb-4 font-bold opacity-95">
            Yayasan Salib Suci
          </p>
          
          <p class="text-xl md:text-2xl mb-8 opacity-90 font-medium">
            Resinda Karawang — Taman Kanak-Kanak
          </p>
          
          <p class="text-base md:text-lg mb-12 opacity-85 max-w-3xl mx-auto leading-relaxed">
            Humaniora School dengan Pendekatan Basic Life Skill & Environmental Learning
          </p>
          
          <div class="flex flex-wrap gap-4 justify-center">
            <a href="#tentang" class="cta-btn inline-flex items-center px-10 py-5 rounded-full text-lg font-bold bg-green-500 text-white hover:bg-green-400 transition-all transform hover:scale-105 shadow-2xl">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
              Jelajahi TK Kami
            </a>
            <a href="#daftar" class="cta-btn inline-flex items-center px-10 py-5 rounded-full text-lg font-bold border-2 border-white hover:bg-white hover:text-green-600 transition-all backdrop-blur-sm bg-white/10">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
              </svg>
              Daftar Sekarang
            </a>
          </div>
        </div>
      </div>
    </div>
    
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-10 animate-bounce">
      <svg class="w-8 h-8 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
      </svg>
    </div>
  </section>

  <div class="max-w-7xl mx-auto px-4 md:px-6 py-8">

    <!-- Tentang TK -->
    <section id="tentang" class="section-spacing bg-white rounded-3xl scroll-reveal">
      <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
          <div class="inline-block px-6 py-2 bg-green-50 rounded-full text-green-600 font-semibold mb-4">
            Profil TK
          </div>
          <h2 class="text-4xl md:text-5xl font-extrabold mb-6">Tentang <span class="gradient-text">TK ISR Resinda</span></h2>
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <img src="<?= asset('assets/img/banner.jpg') ?>" alt="TK ISR Resinda" class="w-full rounded-2xl shadow-2xl">
          </div>
          <div>
            <p class="text-lg text-gray-700 leading-relaxed mb-6">
              TK Ignatius Slamet Riyadi Resinda Karawang merupakan lembaga pendidikan anak usia dini yang menerapkan konsep Humaniora School, dimana kami fokus pada pengembangan karakter, keterampilan hidup dasar, dan pembelajaran lingkungan.
            </p>
            <p class="text-lg text-gray-700 leading-relaxed mb-6">
              Dengan sistem Full Day School, kami memberikan pengalaman belajar yang komprehensif dan menyenangkan bagi putra-putri Anda. Setiap kegiatan dirancang untuk mengembangkan aspek kognitif, afektif, dan psikomotorik anak secara seimbang.
            </p>
            <p class="text-lg text-gray-700 leading-relaxed">
              Kami berkomitmen untuk menciptakan generasi yang cerdas, berkarakter, dan peduli terhadap lingkungan sejak usia dini.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Program Unggulan TK -->
    <section id="program" class="section-spacing scroll-reveal">
      <div class="text-center mb-20">
        <div class="inline-block px-6 py-2 bg-green-50 rounded-full text-green-600 font-semibold mb-4">
          Program Unggulan
        </div>
        <h2 class="text-4xl md:text-6xl font-extrabold mb-6">
          <span class="gradient-text">Program Unggulan</span> TK ISR Resinda
        </h2>
        <p class="text-xl text-gray-600">
          Program pembelajaran yang dirancang khusus untuk tumbuh kembang optimal anak
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-10 max-w-5xl mx-auto">
        <!-- Humaniora School -->
        <div class="announcement-card">
          <div class="announcement-icon">
            <svg class="w-12 h-12 text-green-500 m-auto" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
            </svg>
          </div>
          <div>
            <h5 class="text-xl font-bold mb-3 text-gray-900">Humaniora School</h5>
            <p class="text-gray-600 leading-relaxed">
              Pendekatan pendidikan yang mengutamakan pengembangan karakter humanis, empati, dan nilai-nilai kemanusiaan sejak dini
            </p>
          </div>
        </div>

        <!-- Basic Life Skill -->
        <div class="announcement-card">
          <div class="announcement-icon">
            <svg class="w-12 h-12 text-green-500 m-auto" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
            </svg>
          </div>
          <div>
            <h5 class="text-xl font-bold mb-3 text-gray-900">Basic Life Skill</h5>
            <p class="text-gray-600 leading-relaxed">
              Pembelajaran keterampilan hidup dasar untuk membentuk kemandirian dan kesiapan anak dalam menghadapi kehidupan sehari-hari
            </p>
          </div>
        </div>

        <!-- Full Day School -->
        <div class="announcement-card">
          <div class="announcement-icon">
            <svg class="w-12 h-12 text-green-500 m-auto" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
            </svg>
          </div>
          <div>
            <h5 class="text-xl font-bold mb-3 text-gray-900">Full Day School</h5>
            <p class="text-gray-600 leading-relaxed">
              Program sekolah seharian dengan kegiatan pembelajaran yang variatif, menyenangkan, dan terstruktur untuk perkembangan optimal
            </p>
          </div>
        </div>

        <!-- Environmental Learning Activity -->
        <div class="announcement-card">
          <div class="announcement-icon">
            <svg class="w-12 h-12 text-green-500 m-auto" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0111.304 10.5a.75.75 0 01-.304 1.06l-3 1.5a.75.75 0 11-.67-1.342l2.196-1.098A3.5 3.5 0 015 8.5v-.473a6.01 6.01 0 00-.668-.027z" clip-rule="evenodd"/>
            </svg>
          </div>
          <div>
            <h5 class="text-xl font-bold mb-3 text-gray-900">Environmental Learning Activity</h5>
            <p class="text-gray-600 leading-relaxed">
              Kegiatan pembelajaran lingkungan untuk menumbuhkan kesadaran ekologi dan kepedulian terhadap alam sejak usia dini
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Fasilitas -->
    <section class="section-spacing bg-white rounded-3xl scroll-reveal" id="fasilitas">
      <div class="text-center mb-20">
        <div class="inline-block px-6 py-2 bg-green-50 rounded-full text-green-600 font-semibold mb-4">
          Fasilitas
        </div>
        <h2 class="text-4xl md:text-6xl font-extrabold mb-6">
          Fasilitas <span class="gradient-text">TK ISR Resinda</span>
        </h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          Fasilitas lengkap dan modern untuk mendukung proses pembelajaran
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-green-400 to-green-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
            </svg>
          </div>
          <div class="text-lg font-bold text-gray-900 mb-2 mt-4">Ruang Kelas</div>
          <div class="text-sm text-gray-600">Ruang kelas ber-AC dengan desain ceria dan ramah anak</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-blue-400 to-blue-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
          </div>
          <div class="text-lg font-bold text-gray-900 mb-2 mt-4">Area Bermain</div>
          <div class="text-sm text-gray-600">Playground outdoor dan indoor yang aman dan menyenangkan</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-purple-400 to-purple-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
            </svg>
          </div>
          <div class="text-lg font-bold text-gray-900 mb-2 mt-4">Perpustakaan</div>
          <div class="text-sm text-gray-600">Koleksi buku cerita bergambar untuk menumbuhkan minat baca</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-yellow-400 to-yellow-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M6 3a1 1 0 011-1h.01a1 1 0 010 2H7a1 1 0 01-1-1zm2 3a1 1 0 00-2 0v1a2 2 0 00-2 2v1a2 2 0 00-2 2v.683a3.7 3.7 0 011.055.485 1.704 1.704 0 001.89 0 3.704 3.704 0 014.11 0 1.704 1.704 0 001.89 0 3.704 3.704 0 014.11 0 1.704 1.704 0 001.89 0A3.7 3.7 0 0118 12.683V12a2 2 0 00-2-2V9a2 2 0 00-2-2V6a1 1 0 10-2 0v1h-1V6a1 1 0 10-2 0v1H8V6zm10 8.868a3.704 3.704 0 01-4.055-.036 1.704 1.704 0 00-1.89 0 3.704 3.704 0 01-4.11 0 1.704 1.704 0 00-1.89 0A3.704 3.704 0 012 14.868V17a1 1 0 001 1h14a1 1 0 001-1v-2.132zM9 3a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zm3 0a1 1 0 011-1h.01a1 1 0 110 2H13a1 1 0 01-1-1z" clip-rule="evenodd"/>
            </svg>
          </div>
          <div class="text-lg font-bold text-gray-900 mb-2 mt-4">Kantin Sehat</div>
          <div class="text-sm text-gray-600">Menyediakan makanan bergizi dan sehat untuk anak-anak</div>
        </div>
      </div>
    </section>

    <!-- Statistics -->
    <section class="section-spacing scroll-reveal" id="prestasi">
      <div class="text-center mb-20">
        <div class="inline-block px-6 py-2 bg-green-50 rounded-full text-green-600 font-semibold mb-4">
          Pencapaian Kami
        </div>
        <h2 class="text-4xl md:text-6xl font-extrabold mb-6">
          Prestasi & <span class="gradient-text">Pencapaian</span>
        </h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          Angka-angka yang menunjukkan komitmen kami dalam memberikan layanan terbaik
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-green-400 to-green-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
          </div>
          <div class="text-5xl font-extrabold text-gray-900 mb-3 counter" data-count="250">0</div>
          <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Siswa Aktif</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-blue-400 to-blue-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
          </div>
          <div class="text-5xl font-extrabold text-gray-900 mb-3 counter" data-count="18">0</div>
          <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Guru Berpengalaman</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-yellow-400 to-yellow-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17 3H7v3H3v3c0 3.31 2.69 6 6 6h6c3.31 0 6-2.69 6-6V6h-4V3zM8 21h8v-2H8v2z"/>
            </svg>
          </div>
          <div class="text-5xl font-extrabold text-gray-900 mb-3 counter" data-count="45">0</div>
          <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Prestasi Diraih</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon bg-gradient-to-br from-purple-400 to-purple-600">
            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM3.18 12.4L1 13.5 12 19l3.5-1.86V15L12 18 3.18 12.4z"/>
            </svg>
          </div>
          <div class="text-5xl font-extrabold text-gray-900 mb-3 counter" data-count="17">0</div>
          <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Tahun Berpengalaman</div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="section-spacing scroll-reveal" id="daftar">
      <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-green-600 via-green-500 to-emerald-500 p-16 md:p-24 text-center text-white shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-white opacity-5 rounded-full -ml-40 -mb-40"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full">
          <div class="absolute top-0 left-1/4 w-2 h-2 bg-white rounded-full animate-pulse"></div>
          <div class="absolute bottom-1/4 right-1/4 w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
          <div class="absolute top-1/3 right-1/3 w-2 h-2 bg-white rounded-full animate-pulse" style="animation-delay: 1s;"></div>
        </div>
        <div class="relative z-10">
          <div class="inline-block px-6 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white font-semibold mb-6">
            Pendaftaran Terbuka
          </div>
          <h2 class="text-4xl md:text-6xl font-extrabold mb-8 leading-tight">
            Siap Bergabung dengan TK ISR Resinda?
          </h2>
          <p class="text-xl md:text-2xl mb-12 opacity-95 max-w-3xl mx-auto leading-relaxed">
            Daftarkan putra-putri Anda sekarang dan jadilah bagian dari keluarga besar TK ISR Resinda
          </p>
          <div class="flex flex-wrap gap-5 justify-center">
            <a href="<?= url('kontak.php#daftar') ?>" class="cta-btn inline-flex items-center px-12 py-5 rounded-full text-lg font-bold bg-white text-green-600 hover:bg-gray-100 transition-all transform hover:scale-105 shadow-2xl">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
              </svg>
              Daftar Sekarang
            </a>
            <a href="<?=url('kontak.php') ?>" class="cta-btn inline-flex items-center px-12 py-5 rounded-full text-lg font-bold border-2 border-white hover:bg-white hover:text-green-600 transition-all backdrop-blur-sm bg-white/10">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              Hubungi Kami
            </a>
          </div>
        </div>
      </div>
    </section>

  </div>

  <!-- JavaScript -->
  <script>
   // INI KODE BARU - TAMBAHKAN DI SINI
    // Brosur Modal Functions
    function closeBrosur() {
      const modal = document.getElementById('brosurModal');
      modal.classList.add('hidden');
    }

    // Show brosur on page load (setiap kali refresh)
    window.addEventListener('DOMContentLoaded', () => {
      setTimeout(() => {
        document.getElementById('brosurModal').classList.remove('hidden');
      }, 500);
    });

    // Close modal when clicking outside
    document.getElementById('brosurModal').addEventListener('click', (e) => {
      if (e.target.id === 'brosurModal') {
        closeBrosur();
      }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeBrosur();
      }
    });
    // AKHIR KODE BARU

    // Counter Animation
    document.addEventListener("DOMContentLoaded", () => {
      const counters = document.querySelectorAll(".counter");
      const options = { threshold: 0.6 };

      const animateCounter = (el) => {
        const target = parseInt(el.dataset.count);
        let current = 0;
        const increment = Math.max(1, Math.floor(target / 100));
        
        const updateCounter = () => {
          current += increment;
          if (current >= target) {
            el.textContent = target.toLocaleString();
          } else {
            el.textContent = current.toLocaleString();
            requestAnimationFrame(updateCounter);
          }
        };
        updateCounter();
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, options);

      counters.forEach(counter => observer.observe(counter));
    });

    // Scroll Reveal Animation
    const scrollReveal = () => {
      const reveals = document.querySelectorAll('.scroll-reveal');
      
      reveals.forEach(element => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < windowHeight - elementVisible) {
          element.classList.add('active');
        }
      });
    };

    window.addEventListener('scroll', scrollReveal);
    scrollReveal(); // Initial check

    // Smooth Scroll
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
  </script>

<?php include 'includes/footer.php'; ?>