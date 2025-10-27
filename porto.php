<?php
require_once __DIR__ . '/includes/config.php'; include 'includes/header.php'; ?>

<section class="py-16 bg-gradient-to-br from-gray-50 to-indigo-50">
  <div class="max-w-7xl mx-auto px-4">
    
    <!-- Hero Section -->
    <div class="text-center mb-16">
      <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">Galeri Karya Anak TK</h1>
      <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">Koleksi hasil karya seni, kreativitas, dan karya-karya indah dari anak-anak TK kami yang penuh imajinasi dan semangat belajar</p>
    </div>

    <!-- Category Navigation -->
    <div class="flex flex-wrap justify-center gap-3 mb-12">
      <button class="px-6 py-3 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold shadow-lg hover:shadow-xl transition">Semua Karya</button>
      <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-50 transition border border-gray-300">Melukis</button>
      <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-50 transition border border-gray-300">Kolase</button>
      <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-50 transition border border-gray-300">Kerajinan Tangan</button>
      <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-50 transition border border-gray-300">Origami</button>
      <button class="px-6 py-3 rounded-full bg-white text-gray-700 font-medium hover:bg-gray-50 transition border border-gray-300">Mewarnai</button>
    </div>

    <!-- Featured Projects Section -->
    <div class="mb-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8">Karya Pilihan Bulan Ini</h2>
      <div class="grid md:grid-cols-2 gap-8">
        
        <!-- Featured 1 -->
        <div class="group relative bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-500">
          <div class="aspect-[16/10] bg-gradient-to-br from-purple-400 via-pink-400 to-red-400 relative overflow-hidden">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center text-white p-6">
                <span class="text-2xl font-bold block">Taman Bunga-Bungaku</span>
                <span class="text-sm opacity-90 block mt-2">Lukisan Cat Air • TK A</span>
              </div>
            </div>
            <div class="absolute top-4 right-4 bg-yellow-500 text-black px-4 py-2 rounded-full text-xs font-bold">
              Karya Terbaik
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
          </div>
          <div class="p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Lukisan Taman Bunga</h3>
            <p class="text-gray-600 mb-4">Karya lukisan cat air yang menggambarkan taman bunga penuh warna. Dibuat dengan teknik finger painting dan brush painting oleh kelompok TK A dengan tema "Keindahan Alam".</p>
            <div class="flex flex-wrap gap-2 mb-6">
              <span class="text-xs bg-purple-100 text-purple-700 px-3 py-1 rounded-full font-medium">Cat Air</span>
              <span class="text-xs bg-pink-100 text-pink-700 px-3 py-1 rounded-full font-medium">Tema Alam</span>
              <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium">TK A</span>
            </div>
            <a href="#" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-semibold">
              Lihat Detail Lengkap
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
              </svg>
            </a>
          </div>
        </div>

        <!-- Featured 2 -->
        <div class="group relative bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-500">
          <div class="aspect-[16/10] bg-gradient-to-br from-blue-400 via-cyan-400 to-teal-400 relative overflow-hidden">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="text-center text-white p-6">
                <span class="text-2xl font-bold block">Rumahku Sayang</span>
                <span class="text-sm opacity-90 block mt-2">Kolase Kertas • TK B</span>
              </div>
            </div>
            <div class="absolute top-4 right-4 bg-yellow-500 text-black px-4 py-2 rounded-full text-xs font-bold">
              Karya Terbaik
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
          </div>
          <div class="p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Kolase Rumah Impian</h3>
            <p class="text-gray-600 mb-4">Karya kolase menggunakan berbagai jenis kertas warna-warni yang menggambarkan rumah impian. Dibuat dengan penuh kreativitas oleh anak-anak TK B dalam kegiatan seni rupa.</p>
            <div class="flex flex-wrap gap-2 mb-6">
              <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium">Kolase</span>
              <span class="text-xs bg-cyan-100 text-cyan-700 px-3 py-1 rounded-full font-medium">3D Art</span>
              <span class="text-xs bg-teal-100 text-teal-700 px-3 py-1 rounded-full font-medium">TK B</span>
            </div>
            <a href="#" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-semibold">
              Lihat Detail Lengkap
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
              </svg>
            </a>
          </div>
        </div>

      </div>
    </div>

    <!-- All Projects Grid -->
    <div class="mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-8">Semua Karya Anak</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Project 1 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-indigo-300 to-purple-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Kupu-kupu Cantik
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-indigo-600 bg-indigo-100 px-3 py-1 rounded-full">Mewarnai</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Mewarnai Kupu-kupu</h3>
            <p class="text-gray-600 text-sm mb-4">Hasil karya mewarnai kupu-kupu dengan krayon warna-warni oleh TK A</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-pink-300 to-rose-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Bunga dari Kertas
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-pink-600 bg-pink-100 px-3 py-1 rounded-full">Kerajinan Tangan</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Origami Bunga Mawar</h3>
            <p class="text-gray-600 text-sm mb-4">Kerajinan origami bunga mawar dari kertas lipat warna-warni</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-blue-300 to-cyan-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Pemandangan Pantai
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">Melukis</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Lukisan Pantai</h3>
            <p class="text-gray-600 text-sm mb-4">Lukisan pemandangan pantai dengan teknik finger painting</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 4 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-green-300 to-emerald-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Hewan Peliharaan
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">Kolase</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Kolase Kucing Lucu</h3>
            <p class="text-gray-600 text-sm mb-4">Kolase menggunakan biji-bijian dan kertas tema hewan peliharaan</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 5 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-yellow-300 to-orange-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Mobil-mobilan
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-3 py-1 rounded-full">Kerajinan Tangan</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Mobil dari Kardus</h3>
            <p class="text-gray-600 text-sm mb-4">Kerajinan membuat mobil dari kardus bekas yang dihias warna-warni</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 6 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-purple-300 to-indigo-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Keluargaku
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">Melukis</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Gambar Keluarga</h3>
            <p class="text-gray-600 text-sm mb-4">Lukisan keluarga menggunakan crayon dan spidol warna</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 7 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-red-300 to-pink-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Buah-buahan Segar
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-red-600 bg-red-100 px-3 py-1 rounded-full">Kolase</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Kolase Buah Apel</h3>
            <p class="text-gray-600 text-sm mb-4">Kolase buah apel dari kertas krep dan kertas origami</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 8 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-teal-300 to-green-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Burung Cantik
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-teal-600 bg-teal-100 px-3 py-1 rounded-full">Origami</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Origami Burung</h3>
            <p class="text-gray-600 text-sm mb-4">Hasil karya origami burung dengan berbagai warna indah</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

        <!-- Project 9 -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
          <div class="aspect-video bg-gradient-to-br from-cyan-300 to-blue-300 relative">
            <div class="absolute inset-0 flex items-center justify-center text-white font-semibold">
              Pohon Kehidupan
            </div>
          </div>
          <div class="p-6">
            <span class="text-xs font-semibold text-cyan-600 bg-cyan-100 px-3 py-1 rounded-full">Melukis</span>
            <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">Lukisan Pohon</h3>
            <p class="text-gray-600 text-sm mb-4">Lukisan pohon besar dengan cat air dan teknik stempel daun</p>
            <a href="#" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Selengkapnya →</a>
          </div>
        </div>

      </div>
    </div>

    <!-- Load More Button -->
    <div class="text-center mb-16">
      <button class="px-8 py-3 bg-white border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-purple-600 hover:text-purple-600 transition">
        Muat Lebih Banyak Karya
      </button>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 rounded-3xl p-12 text-white text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-4">Bangga dengan Karya Anak?</h2>
      <p class="text-lg mb-8 opacity-90 max-w-2xl mx-auto">Bagikan karya seni anak Anda kepada kami! Setiap karya adalah hasil dari kreativitas dan imajinasi yang luar biasa</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="<?= url('kontak.php') ?>" class="inline-block px-8 py-3 bg-white text-purple-600 font-bold rounded-xl hover:bg-gray-100 transition">Kirim Karya Anak</a>
        <a href="<?= url('render-art.php') ?>" class="inline-block px-8 py-3 bg-transparent border-2 border-white text-white font-bold rounded-xl hover:bg-white hover:text-purple-600 transition">Lihat Galeri Lainnya</a>
      </div>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>