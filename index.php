<?php
require_once __DIR__ . '/includes/config.php'; 
include 'includes/header.php'; 

// Ambil berita terbaru
require_once __DIR__ . '/models/Berita.php';
$beritaModel = new Berita();
$latestBerita = $beritaModel->getLatest(6);
?>

<style>
  .berita-section-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    transition: all 0.4s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
  }

  .berita-section-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 20px 50px rgba(34, 139, 34, 0.2);
  }

  .berita-section-card-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    position: relative;
  }

  .berita-section-card-body {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .berita-section-category {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    background: rgba(34, 139, 34, 0.1);
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #228B22;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 1rem;
    width: fit-content;
  }

  .berita-section-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.85rem;
    color: #666;
    margin-top: auto;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
  }

  .berita-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    backdrop-filter: blur(8px);
    z-index: 99999;
    overflow-y: auto;
    padding: 2rem;
  }

  .berita-modal.active {
    display: flex;
    align-items: flex-start;
    justify-content: center;
  }

  .berita-modal-content {
    background: white;
    border-radius: 24px;
    max-width: 900px;
    width: 100%;
    margin: 2rem auto;
    position: relative;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
    overflow: hidden;
  }

  .berita-modal-close {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.95);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  }

  .berita-modal-close:hover {
    background: #ff4444;
    transform: rotate(90deg) scale(1.1);
  }

  .berita-modal-close svg {
    width: 24px;
    height: 24px;
    stroke: #333;
    transition: stroke 0.3s ease;
  }

  .berita-modal-close:hover svg {
    stroke: white;
  }

  .berita-modal-header-img {
    width: 100%;
    height: 400px;
    object-fit: cover;
  }

  .berita-modal-body {
    padding: 2rem 3rem 3rem;
    max-height: 70vh;
    overflow-y: auto;
  }

  .berita-modal-body::-webkit-scrollbar {
    width: 8px;
  }

  .berita-modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
  }

  .berita-modal-body::-webkit-scrollbar-thumb {
    background: #228B22;
    border-radius: 4px;
  }

  .berita-modal-body::-webkit-scrollbar-thumb:hover {
    background: #1a6b1a;
  }

  .berita-content {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #333;
  }

  .berita-content p {
    margin-bottom: 1rem;
  }

  @media (max-width: 768px) {
    .berita-modal-content {
      margin: 1rem;
    }
    
    .berita-modal-header-img {
      height: 250px;
    }

    .berita-modal-body {
      padding: 1.5rem;
    }

    .berita-modal-close {
      top: 1rem;
      right: 1rem;
      width: 40px;
      height: 40px;
    }
  }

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

  /* PMB Popup Overlay */
  .pmb-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    backdrop-filter: blur(8px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
  }

  .pmb-popup-overlay.active {
    opacity: 1;
    visibility: visible;
  }

  .pmb-popup-container {
    position: relative;
    max-width: 95vw;
    max-height: 95vh;
    width: auto;
    height: auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
    overflow: hidden;
    transform: scale(0.9);
    transition: transform 0.4s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .pmb-popup-overlay.active .pmb-popup-container {
    transform: scale(1);
  }

  .pmb-close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.95);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  }

  .pmb-close-btn:hover {
    background: #ff4444;
    transform: rotate(90deg) scale(1.1);
  }

  .pmb-close-btn svg {
    width: 24px;
    height: 24px;
    stroke: #333;
    transition: stroke 0.3s ease;
  }

  .pmb-close-btn:hover svg {
    stroke: white;
  }

  .pmb-popup-content {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: auto;
    max-height: 95vh;
  }

  .pmb-popup-content img {
    max-width: 100%;
    max-height: 95vh;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
  }

  .pmb-floating-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
    border-radius: 15px;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9998;
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
    transition: all 0.3s ease;
    overflow: hidden;
  }

  .pmb-floating-btn.active {
    display: flex;
  }

  .pmb-floating-btn:hover {
    transform: scale(1.1) translateY(-5px);
    box-shadow: 0 12px 35px rgba(255, 107, 53, 0.6);
  }

  .pmb-floating-btn img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  @keyframes pulseRing {
    0% {
      transform: scale(1);
      opacity: 1;
    }
    100% {
      transform: scale(1.5);
      opacity: 0;
    }
  }

  .pmb-floating-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 15px;
    border: 3px solid #FF6B35;
    animation: pulseRing 2s infinite;
  }

  @media (max-width: 768px) {
    .pmb-popup-container {
      max-width: 98vw;
      max-height: 98vh;
      border-radius: 15px;
    }

    .pmb-popup-content img {
      max-height: 98vh;
    }

    .pmb-close-btn {
      width: 40px;
      height: 40px;
      top: 10px;
      right: 10px;
    }

    .pmb-floating-btn {
      width: 60px;
      height: 60px;
      bottom: 20px;
      right: 20px;
      border-radius: 12px;
    }

    .pmb-floating-btn::before {
      border-radius: 12px;
    }
  }

  .pmb-popup-content::-webkit-scrollbar {
    width: 8px;
    height: 8px;
  }

  .pmb-popup-content::-webkit-scrollbar-track {
    background: #f1f1f1;
  }

  .pmb-popup-content::-webkit-scrollbar-thumb {
    background: #FF6B35;
    border-radius: 4px;
  }

  .pmb-popup-content::-webkit-scrollbar-thumb:hover {
    background: #F7931E;
  }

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

  .gradient-text {
    background: linear-gradient(90deg, #228B22, #FFD700);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .welcome-bg {
    background: linear-gradient(135deg, #228B22 0%, #32CD32 100%);
    border-radius: 30px;
    position: relative;
    overflow: hidden;
  }

  .welcome-bg::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
  }

  .welcome-bg::after {
    content: '';
    position: absolute;
    bottom: -50%;
    left: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
    animation: float 8s ease-in-out infinite reverse;
  }

  .timeline-item {
    position: relative;
    padding-left: 50px;
    margin-bottom: 2.5rem;
  }

  .timeline-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 5px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: linear-gradient(135deg, #228B22, #FFD700);
    box-shadow: 0 0 0 6px rgba(34, 139, 34, 0.15);
  }

  .timeline-item::after {
    content: '';
    position: absolute;
    left: 8px;
    top: 25px;
    width: 2px;
    height: calc(100% + 15px);
    background: linear-gradient(180deg, #228B22, transparent);
  }

  .timeline-item:last-child::after {
    display: none;
  }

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

  .partner-logo {
    filter: grayscale(100%);
    opacity: 0.6;
    transition: all 0.3s ease;
  }

  .partner-logo:hover {
    filter: grayscale(0%);
    opacity: 1;
    transform: scale(1.08);
  }

  .history-card {
    background: white;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
  }

  .scroll-reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s ease;
  }

  .scroll-reveal.active {
    opacity: 1;
    transform: translateY(0);
  }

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

  .video-wrapper {
    position: relative;
    background: #000;
  }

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

  .pmb-banner {
    background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
    border-radius: 25px;
    padding: 40px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(255, 107, 53, 0.3);
  }

  .pmb-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
    border-radius: 50%;
    animation: float 8s ease-in-out infinite;
  }

  .pmb-banner::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite reverse;
  }

  .pmb-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.9rem;
    letter-spacing: 1px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    animation: pulse 2s ease-in-out infinite;
  }

  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .animate-slide-up {
    animation: slideUp 0.8s ease-out forwards;
  }

@media (max-width: 640px){
  .video-hero { height: 78vh; min-height: 480px; }
  .section-spacing { padding: 3.5rem 1rem; }
}
@media (max-width: 480px){
  .video-hero { height: 72vh; min-height: 420px; }
}
</style>
  <!-- INI KODE BARU - TAMBAHKAN DI SINI -->
<!-- PMB Popup Overlay -->
<div class="pmb-popup-overlay" id="pmbPopup">
  <div class="pmb-popup-container">
    <button class="pmb-close-btn" id="closePmbPopup" aria-label="Close">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
    <div class="pmb-popup-content">
      <img src="<?= asset('assets/img/pmb.webp') ?>" alt="Brosur Penerimaan Murid Baru 2025/2026" loading="eager">
    </div>
  </div>
</div>

<!-- PMB Floating Button -->
<div class="pmb-floating-btn" id="pmbFloatingBtn">
  <img src="<?= asset('assets/img/pmb.webp') ?>" alt="PMB">
</div>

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
      <!-- Berita Terkini Section -->
  <section class="section-spacing scroll-reveal" id="berita">
    <div class="text-center mb-20">
      <div class="inline-block px-6 py-2 bg-green-50 rounded-full text-green-600 font-semibold mb-4">
        📰 Berita & Informasi
      </div>
      <h2 class="text-2xl md:text-4xl lg:text-5xl font-extrabold mb-6">
        <span class="gradient-text">Berita</span> Terkini
      </h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        Update terbaru tentang kegiatan, prestasi, dan pencapaian Ignatius Slamet Riyadi
      </p>
    </div>

    <?php if (empty($latestBerita)): ?>
      <div class="text-center py-16">
        <div class="text-6xl mb-4">📭</div>
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Berita</h3>
        <p class="text-gray-600">Berita akan segera hadir. Stay tuned!</p>
      </div>
    <?php else: ?>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($latestBerita as $berita): ?>
          <article class="berita-section-card">
            <div class="relative overflow-hidden">
              <?php if (!empty($berita['image_path'])): ?>
                <img src="<?= asset($berita['image_path']) ?>" 
                     alt="<?= htmlspecialchars($berita['title']) ?>" 
                     class="berita-section-card-image">
              <?php else: ?>
                <div class="berita-section-card-image bg-gradient-to-br from-green-400 to-green-600"></div>
              <?php endif; ?>
              <div class="absolute top-4 left-4">
                <span class="berita-section-category">
                  <?php
                    $catIcons = [
                      'akademik' => '📚 Akademik',
                      'prestasi' => '🏆 Prestasi',
                      'kegiatan' => '🎉 Kegiatan',
                      'pengumuman' => '📢 Pengumuman'
                    ];
                    echo $catIcons[$berita['category']] ?? '📰 Berita';
                  ?>
                </span>
              </div>
            </div>
            
            <div class="berita-section-card-body">
              <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                <?= htmlspecialchars($berita['title']) ?>
              </h3>
              
              <?php if (!empty($berita['excerpt'])): ?>
                <p class="text-gray-600 mb-4 line-clamp-3 flex-1">
                  <?= htmlspecialchars($berita['excerpt']) ?>
                </p>
              <?php endif; ?>
              
              <div class="berita-section-meta">
                <span>
                  <i class="far fa-calendar mr-1"></i> 
                  <?= date('d M Y', strtotime($berita['created_at'])) ?>
                </span>
                <span>
                  <i class="far fa-eye mr-1"></i> 
                  <?= number_format($berita['views']) ?>
                </span>
              </div>
              
              <button onclick="openBeritaModal(<?= $berita['id'] ?>)" 
                      class="mt-4 inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors">
                Baca Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      
      <div class="text-center mt-12">
        <a href="<?= url('berita.php') ?>" class="inline-flex items-center px-8 py-4 bg-green-600 text-white rounded-full font-bold hover:bg-green-700 transition-all transform hover:scale-105 shadow-lg">
          Lihat Semua Berita
          <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </a>
      </div>
    <?php endif; ?>
  </section>

  <!-- Modal untuk Detail Berita -->
  <div id="beritaModal" class="berita-modal">
    <div class="berita-modal-content">
      <button class="berita-modal-close" onclick="closeBeritaModal()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
      <div id="beritaModalContent"></div>
    </div>
  </div>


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
<?php include 'includes/footer.php'; ?>
<!-- JavaScript -->
<script>
// Data berita untuk modal
const beritaData = {
  <?php foreach ($latestBerita as $index => $berita): ?>
    <?= $berita['id'] ?>: {
      id: <?= $berita['id'] ?>,
      slug: <?= json_encode($berita['slug'] ?? '') ?>,
      title: <?= json_encode($berita['title']) ?>,
      category: <?= json_encode($berita['category']) ?>,
      image: <?= json_encode($berita['image_path'] ?? '') ?>,
      excerpt: <?= json_encode($berita['excerpt'] ?? '') ?>,
      content: <?= json_encode($berita['content'] ?? '') ?>,
      author: <?= json_encode($berita['author_name'] ?? 'Admin') ?>,
      date: <?= json_encode(date('d F Y', strtotime($berita['created_at']))) ?>,
      views: <?= (int)$berita['views'] ?>
    }<?= $index < count($latestBerita) - 1 ? ',' : '' ?>
  <?php endforeach; ?>
};

// Fungsi untuk membuka modal berita
function openBeritaModal(id) {
  const berita = beritaData[id];
  if (!berita) return;

  const modal = document.getElementById('beritaModal');
  const content = document.getElementById('beritaModalContent');
  
  const catIcons = {
    'akademik': '📚 Akademik',
    'prestasi': '🏆 Prestasi',
    'kegiatan': '🎉 Kegiatan',
    'pengumuman': '📢 Pengumuman'
  };
  
  const categoryLabel = catIcons[berita.category] || '📰 Berita';
  
  // Konversi line break menjadi paragraf
  const contentParagraphs = berita.content
    .split('\n')
    .filter(p => p.trim())
    .map(p => `<p>${p}</p>`)
    .join('');
  
  // Gunakan slug jika tersedia, fallback ke id
  const detailUrl = berita.slug 
    ? `berita-detail.php?slug=${encodeURIComponent(berita.slug)}`
    : `berita-detail.php?id=${berita.id}`;
  
  content.innerHTML = `
    ${berita.image ? `<img src="<?= url('') ?>${berita.image}" alt="${berita.title}" class="berita-modal-header-img">` : '<div class="berita-modal-header-img bg-gradient-to-br from-green-400 to-green-600"></div>'}
    <div class="berita-modal-body">
      <div class="mb-4">
        <span class="berita-section-category">${categoryLabel}</span>
      </div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 leading-tight">
        ${berita.title}
      </h2>
      <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-6 pb-6 border-b-2 border-gray-100">
        <span><i class="fas fa-user mr-2"></i>${berita.author}</span>
        <span><i class="fas fa-calendar mr-2"></i>${berita.date}</span>
        <span><i class="fas fa-eye mr-2"></i>${berita.views.toLocaleString()} views</span>
      </div>
      
      ${berita.excerpt ? `
        <div class="text-xl text-gray-700 font-medium mb-6 pb-6 border-b-2 border-gray-100">
          ${berita.excerpt}
        </div>
      ` : ''}
      
      <div class="berita-content">
        ${contentParagraphs}
      </div>
      
      <div class="mt-8 pt-8 border-t-2 border-gray-100">
        <a href="${detailUrl}" class="inline-flex items-center px-8 py-4 bg-green-600 text-white rounded-full font-bold hover:bg-green-700 transition-all transform hover:scale-105 shadow-lg">
          Lihat Detail Lengkap
          <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </a>
      </div>
    </div>
  `;
  
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
  
  // Increment view count
  incrementBeritaView(id);
}

// Fungsi untuk menutup modal berita
function closeBeritaModal() {
  const modal = document.getElementById('beritaModal');
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

// Fungsi untuk increment view count
function incrementBeritaView(id) {
  fetch('<?= url('api/berita-view.php') ?>?id=' + id, {
    method: 'POST'
  }).catch(() => {});
}

// Close modal ketika klik di luar content
document.getElementById('beritaModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeBeritaModal();
  }
});

// Close modal dengan ESC key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeBeritaModal();
  }
});

// PMB Popup Management
document.addEventListener("DOMContentLoaded", () => {
  const pmbPopup = document.getElementById('pmbPopup');
  const closePmbPopup = document.getElementById('closePmbPopup');
  const pmbFloatingBtn = document.getElementById('pmbFloatingBtn');
  
  // Show popup on page load with delay
  setTimeout(() => {
    pmbPopup.classList.add('active');
    document.body.style.overflow = 'hidden';
  }, 1000);
  
  // Close popup function
  const closePopup = () => {
    pmbPopup.classList.remove('active');
    document.body.style.overflow = '';
    pmbFloatingBtn.classList.add('active');
  };
  
  // Close button click
  closePmbPopup.addEventListener('click', closePopup);
  
  // Close when clicking outside
  pmbPopup.addEventListener('click', (e) => {
    if (e.target === pmbPopup) {
      closePopup();
    }
  });
  
  // Close with ESC key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && pmbPopup.classList.contains('active')) {
      closePopup();
    }
  });
  
  // Reopen popup from floating button
  pmbFloatingBtn.addEventListener('click', () => {
    pmbPopup.classList.add('active');
    pmbFloatingBtn.classList.remove('active');
    document.body.style.overflow = 'hidden';
  });
});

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
