    <!-- Semua Ekstrakurikuler-->

<?php include '../includes/header.php'; ?>

<section class="py-16 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
  <div class="max-w-7xl mx-auto px-4">
    
    <!-- Hero Section -->
    <div class="text-center mb-16">
      <div class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold mb-4">
        Program Pengembangan Anak TK
      </div>
      <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Program Ekstrakurikuler TK ISR Resinda</h1>
      <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">Mengembangkan bakat, kreativitas, dan keterampilan motorik anak usia dini melalui kegiatan yang menyenangkan dan edukatif</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid md:grid-cols-4 gap-6 mb-16">
      <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
        <div class="text-4xl font-bold text-indigo-600 mb-2">12+</div>
        <p class="text-gray-600 font-medium">Program Kegiatan</p>
      </div>
      <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
        <div class="text-4xl font-bold text-purple-600 mb-2">20+</div>
        <p class="text-gray-600 font-medium">Guru Pembimbing</p>
      </div>
      <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
        <div class="text-4xl font-bold text-pink-600 mb-2">200+</div>
        <p class="text-gray-600 font-medium">Anak Aktif</p>
      </div>
      <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
        <div class="text-4xl font-bold text-orange-600 mb-2">100%</div>
        <p class="text-gray-600 font-medium">Aman & Menyenangkan</p>
      </div>
    </div>

    <!-- Category Navigation -->
    <div class="mb-12">
      <div class="flex flex-wrap justify-center gap-3">
        <button onclick="filterCategory('all')" class="filter-btn active px-6 py-2 rounded-full font-semibold transition bg-indigo-600 text-white">
          Semua
        </button>
        <button onclick="filterCategory('creative')" class="filter-btn px-6 py-2 rounded-full font-semibold transition bg-white text-gray-700 hover:bg-indigo-50">
          Seni & Kreativitas
        </button>
        <button onclick="filterCategory('sports')" class="filter-btn px-6 py-2 rounded-full font-semibold transition bg-white text-gray-700 hover:bg-indigo-50">
          Motorik & Olahraga
        </button>
        <button onclick="filterCategory('cognitive')" class="filter-btn px-6 py-2 rounded-full font-semibold transition bg-white text-gray-700 hover:bg-indigo-50">
          Kognitif & Bahasa
        </button>
      </div>
    </div>

    <!-- Creative Arts Section -->
    <div class="mb-16 category-section" data-category="creative">
      <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-900">Seni & Kreativitas</h2>
      </div>
      
      <div class="grid md:grid-cols-3 gap-6">
        
        <!-- Menggambar & Mewarnai -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group">
          <div class="h-48 bg-gradient-to-br from-blue-500 to-cyan-500 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=500" alt="Menggambar" class="w-full h-full object-cover opacity-80 group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute top-4 right-4 px-3 py-1 bg-yellow-400 text-gray-900 text-xs font-bold rounded-full">
              POPULER
            </div>
            <div class="absolute bottom-4 left-4 right-4">
              <h3 class="text-xl font-bold text-white">Menggambar & Mewarnai</h3>
            </div>
          </div>
          <div class="p-6">
            <p class="text-gray-600 text-sm mb-4">Mengembangkan kreativitas dan imajinasi anak melalui kegiatan menggambar, mewarnai dengan crayon, pensil warna, dan cat air.</p>
            
            <div class="space-y-2 mb-4">
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                </svg>
                <span>Senin & Rabu, 09:00 - 10:00</span>
              </div>
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
                <span>Usia 4-6 Tahun</span>
              </div>
            </div>

            <div class="border-t pt-4">
              <p class="text-sm font-bold text-gray-900 mb-2">✨ Manfaat:</p>
              <ul class="space-y-1 text-sm text-gray-600">
                <li>• Meningkatkan kreativitas dan imajinasi</li>
                <li>• Melatih koordinasi tangan dan mata</li>
                <li>• Mengekspresikan emosi melalui seni</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Kerajinan Tangan -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group">
          <div class="h-48 bg-gradient-to-br from-purple-500 to-pink-500 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1572721546624-05bf65ad7679?w=500" alt="Kerajinan" class="w-full h-full object-cover opacity-80 group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4">
              <h3 class="text-xl font-bold text-white">Kerajinan Tangan</h3>
            </div>
          </div>
          <div class="p-6">
            <p class="text-gray-600 text-sm mb-4">Membuat berbagai kerajinan dari kertas, plastisin, clay, dan bahan daur ulang untuk melatih motorik halus.</p>
            
            <div class="space-y-2 mb-4">
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                </svg>
                <span>Selasa & Kamis, 09:00 - 10:00</span>
              </div>
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
                <span>Usia 4-6 Tahun</span>
              </div>
            </div>

            <div class="border-t pt-4">
              <p class="text-sm font-bold text-gray-900 mb-2">✨ Manfaat:</p>
              <ul class="space-y-1 text-sm text-gray-600">
                <li>• Melatih keterampilan motorik halus</li>
                <li>• Mengasah kesabaran dan ketelitian</li>
                <li>• Mengenal berbagai tekstur dan bahan</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Musik & Menyanyi -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group">
          <div class="h-48 bg-gradient-to-br from-orange-500 to-red-500 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500" alt="Musik" class="w-full h-full object-cover opacity-80 group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4">
              <h3 class="text-xl font-bold text-white">Musik & Menyanyi</h3>
            </div>
          </div>
          <div class="p-6">
            <p class="text-gray-600 text-sm mb-4">Bernyanyi lagu anak-anak, bermain alat musik sederhana seperti angklung, triangle, dan marakas.</p>
            
            <div class="space-y-2 mb-4">
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                </svg>
                <span>Rabu & Jumat, 10:00 - 11:00</span>
              </div>
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
                <span>Usia 3-6 Tahun</span>
              </div>
            </div>

            <div class="border-t pt-4">
              <p class="text-sm font-bold text-gray-900 mb-2">✨ Manfaat:</p>
              <ul class="space-y-1 text-sm text-gray-600">
                <li>• Mengembangkan kepekaan musikal</li>
                <li>• Melatih memori melalui lirik lagu</li>
                <li>• Meningkatkan kepercayaan diri</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Tari & Gerak -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group">
          <div class="h-48 bg-gradient-to-br from-green-500 to-emerald-500 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=500" alt="Tari" class="w-full h-full object-cover opacity-80 group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4">
              <h3 class="text-xl font-bold text-white">Tari & Gerak Kreatif</h3>
            </div>
          </div>
          <div class="p-6">
            <p class="text-gray-600 text-sm mb-4">Menari dan bergerak mengikuti irama musik, tarian tradisional sederhana dan gerak bebas kreatif.</p>
            
            <div class="space-y-2 mb-4">
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                </svg>
                <span>Senin & Kamis, 10:00 - 11:00</span>
              </div>
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
                <span>Usia 4-6 Tahun</span>
              </div>
            </div>

            <div class="border-t pt-4">
              <p class="text-sm font-bold text-gray-900 mb-2">✨ Manfaat:</p>
              <ul class="space-y-1 text-sm text-gray-600">
                <li>• Melatih koordinasi dan keseimbangan</li>
                <li>• Mengekspresikan diri melalui gerakan</li>
                <li>• Mengenal budaya Indonesia</li>
              </ul>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Sports & Motor Skills Section -->
    <div class="mb-16 category-section" data-category="sports">
      <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-900">Motorik & Olahraga</h2>
      </div>
      
      <div class="grid md:grid-cols-4 gap-6">
        
        <!-- Senam & Yoga -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=500" alt="Senam" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">🤸</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Senam & Yoga Anak</h3>
            <p class="text-gray-600 text-sm mb-3">Latihan senam pagi, gerakan yoga sederhana untuk kelenturan dan keseimbangan tubuh</p>
            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
              <span>⏰</span>
              <span>Selasa & Jumat 07:30</span>
            </div>
          </div>
        </div>

        <!-- Mini Soccer -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=500" alt="Soccer" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">⚽</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Mini Soccer</h3>
            <p class="text-gray-600 text-sm mb-3">Bermain bola dengan aturan sederhana, melatih kerjasama tim dan motorik kasar</p>
            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
              <span>⏰</span>
              <span>Rabu & Sabtu 08:00</span>
            </div>
          </div>
        </div>

        <!-- Berenang -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1519315901367-f34ff9154487?w=500" alt="Berenang" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">🏊</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Berenang</h3>
            <p class="text-gray-600 text-sm mb-3">Pengenalan air dan teknik renang dasar di kolam anak dengan pengawasan ketat</p>
            <div class="flex items-center gap-2 text-xs text-yellow-600 font-semibold bg-yellow-50 px-3 py-2 rounded-lg">
              <span>⭐</span>
              <span>Instruktur Bersertifikat</span>
            </div>
          </div>
        </div>

        <!-- Permainan Tradisional -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1503095396549-807759245b35?w=500" alt="Tradisional" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">🎯</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Permainan Tradisional</h3>
            <p class="text-gray-600 text-sm mb-3">Congklak, egrang mini, bakiak, dan permainan tradisional lainnya</p>
            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
              <span>⏰</span>
              <span>Kamis 09:00 - 10:00</span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Cognitive & Language Section -->
    <div class="mb-16 category-section" data-category="cognitive">
      <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-900">Kognitif & Bahasa</h2>
      </div>
      
      <div class="grid md:grid-cols-4 gap-6">
        
        <!-- Story Telling -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=500" alt="Story Telling" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">📚</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Story Telling</h3>
            <p class="text-gray-600 text-sm mb-3">Mendengarkan dan bercerita dengan boneka tangan, big book, dan media interaktif</p>
            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
              <span>⏰</span>
              <span>Senin & Rabu 13:00</span>
            </div>
          </div>
        </div>

        <!-- English Fun -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=500" alt="English" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">🗣️</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">English for Kids</h3>
            <p class="text-gray-600 text-sm mb-3">Belajar bahasa Inggris melalui lagu, games, dan aktivitas menyenangkan</p>
            <div class="flex items-center gap-2 text-xs text-yellow-600 font-semibold bg-yellow-50 px-3 py-2 rounded-lg">
              <span>⭐</span>
              <span>Native Speaker</span>
            </div>
          </div>
        </div>

        <!-- Cooking Class -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=500" alt="Cooking" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">👨‍🍳</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Cooking Class</h3>
            <p class="text-gray-600 text-sm mb-3">Membuat makanan sederhana tanpa api, belajar mengikuti instruksi dan mengukur</p>
            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
              <span>⏰</span>
              <span>Jumat 10:00 - 11:00</span>
            </div>
          </div>
        </div>

        <!-- Sains Kecil -->
        <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition group">
          <div class="h-40 relative overflow-hidden">
            <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500" alt="Sains" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-3 left-3">
              <span class="text-3xl">🔬</span>
            </div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Sains untuk Anak</h3>
            <p class="text-gray-600 text-sm mb-3">Eksperimen sederhana: gunung meletus, pelangi air, tanaman tumbuh</p>
            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
              <span>⏰</span>
              <span>Selasa 13:00 - 14:00</span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Benefits Section -->
    <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-12 mb-16 text-white">
      <h2 class="text-3xl font-bold mb-8 text-center">Manfaat Program Ekstrakurikuler TK</h2>
      <div class="grid md:grid-cols-4 gap-6">
        
        <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-center">
          <div class="w-16 h-16 bg-white/20 rounded-full mx-auto mb-4 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-bold mb-2">Tumbuh Kembang Optimal</h3>
          <p class="text-sm opacity-90">Stimulasi motorik halus dan kasar secara seimbang</p>
        </div>

        <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-center">
          <div class="w-16 h-16 bg-white/20 rounded-full mx-auto mb-4 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-bold mb-2">Sosialisasi</h3>
          <p class="text-sm opacity-90">Belajar berinteraksi dan bermain bersama teman</p>
        </div>

        <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-center">
          <div class="w-16 h-16 bg-white/20 rounded-full mx-auto mb-4 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-bold mb-2">Kreativitas Tanpa Batas</h3>
          <p class="text-sm opacity-90">Eksplorasi imajinasi melalui seni dan permainan</p>
        </div>

        <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-center">
          <div class="w-16 h-16 bg-white/20 rounded-full mx-auto mb-4 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
          </div>
          <h3 class="text-lg font-bold mb-2">Kemandirian</h3>
          <p class="text-sm opacity-90">Melatih kepercayaan diri dan tanggung jawab</p>
        </div>

      </div>
    </div>

    <!-- Achievement Highlights -->
    <div class="mb-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Pencapaian Program TK Kami</h2>
      <div class="grid md:grid-cols-3 gap-6">
        
        <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl p-8 text-white">
          <div class="text-6xl mb-4">🎨</div>
          <h3 class="text-2xl font-bold mb-2">200+ Karya</h3>
          <p class="text-yellow-100">Hasil karya seni anak dipamerkan setiap semester</p>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 text-white">
          <div class="text-6xl mb-4">😊</div>
          <h3 class="text-2xl font-bold mb-2">100% Happy</h3>
          <p class="text-blue-100">Anak-anak senang dan antusias mengikuti kegiatan</p>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-8 text-white">
          <div class="text-6xl mb-4">👨‍👩‍👧‍👦</div>
          <h3 class="text-2xl font-bold mb-2">Puas Orang Tua</h3>
          <p class="text-purple-100">Tingkat kepuasan orang tua terhadap perkembangan anak</p>
        </div>

      </div>
    </div>

    <!-- Schedule Overview -->
    <div class="bg-white rounded-3xl p-12 shadow-xl mb-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Jadwal Kegiatan Ekstrakurikuler TK</h2>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-indigo-50">
              <th class="px-6 py-4 text-left font-bold text-gray-900">Hari</th>
              <th class="px-6 py-4 text-left font-bold text-gray-900">Waktu</th>
              <th class="px-6 py-4 text-left font-bold text-gray-900">Kegiatan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-semibold text-gray-900">Senin</td>
              <td class="px-6 py-4 text-gray-600">09:00 - 11:00</td>
              <td class="px-6 py-4 text-gray-600">Menggambar & Mewarnai, Tari & Gerak Kreatif, Story Telling</td>
            </tr>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-semibold text-gray-900">Selasa</td>
              <td class="px-6 py-4 text-gray-600">07:30 - 13:00</td>
              <td class="px-6 py-4 text-gray-600">Senam & Yoga, Kerajinan Tangan, Sains untuk Anak</td>
            </tr>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-semibold text-gray-900">Rabu</td>
              <td class="px-6 py-4 text-gray-600">08:00 - 13:00</td>
              <td class="px-6 py-4 text-gray-600">Mini Soccer, Menggambar & Mewarnai, Musik & Menyanyi, Story Telling</td>
            </tr>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-semibold text-gray-900">Kamis</td>
              <td class="px-6 py-4 text-gray-600">09:00 - 11:00</td>
              <td class="px-6 py-4 text-gray-600">Kerajinan Tangan, Tari & Gerak Kreatif, Permainan Tradisional</td>
            </tr>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-semibold text-gray-900">Jumat</td>
              <td class="px-6 py-4 text-gray-600">07:30 - 11:00</td>
              <td class="px-6 py-4 text-gray-600">Senam & Yoga, Musik & Menyanyi, Cooking Class</td>
            </tr>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-semibold text-gray-900">Sabtu</td>
              <td class="px-6 py-4 text-gray-600">08:00 - 10:00</td>
              <td class="px-6 py-4 text-gray-600">Mini Soccer, English for Kids, Berenang (khusus peserta)</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="mt-6 p-4 bg-yellow-50 rounded-xl border border-yellow-200">
        <p class="text-sm text-gray-700"><strong>📌 Catatan:</strong> Jadwal dapat berubah disesuaikan dengan kondisi dan kebutuhan anak. Orang tua akan diberitahu terlebih dahulu jika ada perubahan jadwal.</p>
      </div>
    </div>

    <!-- Gallery Section -->
    <div class="mb-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Galeri Kegiatan Anak TK</h2>
      <div class="grid md:grid-cols-4 gap-4">
        
        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=500" alt="Kegiatan 1" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Story Telling Time</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=500" alt="Kegiatan 2" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Menggambar & Mewarnai</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1572721546624-05bf65ad7679?w=500" alt="Kegiatan 3" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Kerajinan Tangan</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=500" alt="Kegiatan 4" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Senam Pagi</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=500" alt="Kegiatan 5" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Tari Tradisional</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=500" alt="Kegiatan 6" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Mini Soccer</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=500" alt="Kegiatan 7" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">English Fun</p>
            </div>
          </div>
        </div>

        <div class="relative group overflow-hidden rounded-xl shadow-lg">
          <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=500" alt="Kegiatan 8" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition">
            <div class="absolute bottom-4 left-4">
              <p class="text-white font-bold">Cooking Class</p>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Testimonials -->
    <div class="mb-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Kata Orang Tua</h2>
      <div class="grid md:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-2xl p-6 shadow-lg">
          <div class="flex items-center gap-4 mb-4">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100" alt="Bu Sarah" class="w-12 h-12 rounded-full object-cover">
            <div>
              <h4 class="font-bold text-gray-900">Bu Sarah Wijaya</h4>
              <p class="text-sm text-gray-600">Orang Tua Kenzie (5 tahun)</p>
            </div>
          </div>
          <p class="text-gray-600 text-sm italic mb-4">"Kenzie jadi lebih percaya diri sejak ikut program menggambar dan tari. Dia selalu excited setiap hari sekolah dan sudah bisa menunjukkan hasil karyanya sendiri. Terima kasih TK ISR Resinda!"</p>
          <div class="flex gap-1">
            <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg">
          <div class="flex items-center gap-4 mb-4">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100" alt="Pak Andi" class="w-12 h-12 rounded-full object-cover">
            <div>
              <h4 class="font-bold text-gray-900">Pak Andi Pratama</h4>
              <p class="text-sm text-gray-600">Orang Tua Kayla (6 tahun)</p>
            </div>
          </div>
          <p class="text-gray-600 text-sm italic mb-4">"Program berenang dan mini soccer sangat membantu Kayla yang aktif. Motorik kasarnya berkembang pesat dan dia jadi lebih mudah bersosialisasi dengan teman-teman. Sangat direkomendasikan!"</p>
          <div class="flex gap-1">
            <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg">
          <div class="flex items-center gap-4 mb-4">
            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100" alt="Bu Dina" class="w-12 h-12 rounded-full object-cover">
            <div>
              <h4 class="font-bold text-gray-900">Bu Dina Kusuma</h4>
              <p class="text-sm text-gray-600">Orang Tua Arjuna (4 tahun)</p>
            </div>
          </div>
          <p class="text-gray-600 text-sm italic mb-4">"Arjuna yang tadinya pemalu sekarang berani tampil di depan teman-temannya berkat program musik dan story telling. Guru-gurunya sangat sabar dan perhatian. Perkembangan anak terlihat jelas!"</p>
          <div class="flex gap-1">
            <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
          </div>
        </div>

      </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-white rounded-3xl p-12 shadow-xl mb-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Pertanyaan Umum</h2>
      <div class="space-y-4 max-w-3xl mx-auto">
        
        <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-300 transition">
          <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
            <span class="text-indigo-600">💰</span>
            Apakah ada biaya tambahan untuk ekstrakurikuler?
          </h3>
          <p class="text-gray-600 text-sm">Sebagian besar program sudah termasuk dalam biaya pendidikan. Hanya program khusus seperti berenang yang memerlukan biaya tambahan untuk instruktur dan perawatan kolam sekitar Rp 150.000/bulan.</p>
        </div>

        <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-300 transition">
          <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
            <span class="text-indigo-600">🎯</span>
            Berapa lama durasi setiap kegiatan?
          </h3>
          <p class="text-gray-600 text-sm">Setiap sesi berlangsung 45-60 menit, disesuaikan dengan daya konsentrasi anak usia TK. Kami memastikan anak tidak kelelahan dan tetap enjoy selama kegiatan.</p>
        </div>

        <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-300 transition">
          <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
            <span class="text-indigo-600">👶</span>
            Apakah anak usia 3 tahun sudah bisa ikut?
          </h3>
          <p class="text-gray-600 text-sm">Ya, beberapa program seperti musik, senam, dan story telling sudah bisa diikuti anak usia 3 tahun. Kami akan memberikan pendampingan khusus untuk anak yang masih sangat kecil.</p>
        </div>

        <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-300 transition">
          <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
            <span class="text-indigo-600">✅</span>
            Apakah orang tua bisa mendampingi?
          </h3>
          <p class="text-gray-600 text-sm">Untuk masa adaptasi (2-4 minggu pertama), orang tua boleh mendampingi. Setelah itu, kami mendorong kemandirian anak dengan pengawasan penuh dari guru yang berpengalaman.</p>
        </div>

        <div class="border border-gray-200 rounded-xl p-6 hover:border-indigo-300 transition">
          <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
            <span class="text-indigo-600">📋</span>
            Bagaimana jika anak tidak suka kegiatan tertentu?
          </h3>
          <p class="text-gray-600 text-sm">Kami memberikan fleksibilitas. Anak bisa mencoba berbagai program dan memilih yang paling sesuai dengan minatnya. Guru kami akan berkomunikasi dengan orang tua untuk perkembangan optimal anak.</p>
        </div>

      </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-12 text-white text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-4">Mari Bergabung dengan TK ISR Resinda!</h2>
      <p class="text-lg mb-8 opacity-90 max-w-2xl mx-auto">Daftarkan buah hati Anda dan biarkan mereka berkembang dengan optimal melalui program ekstrakurikuler yang menyenangkan dan edukatif!</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="../kontak.php#daftar" class="inline-block px-8 py-3 bg-white text-indigo-600 font-bold rounded-xl hover:bg-gray-100 transition shadow-lg">Daftar Sekarang</a>
        <a href="../kontak.php" class="inline-block px-8 py-3 bg-transparent border-2 border-white text-white font-bold rounded-xl hover:bg-white hover:text-indigo-600 transition">Hubungi Kami</a>
      </div>
      
      <div class="mt-8 pt-8 border-t border-white/20">
        <p class="text-sm opacity-75">📞 Informasi lebih lanjut hubungi: (0267) 8604065</p>
        <p class="text-sm opacity-75 mt-2">📧 Email: info@smaslametriyadi-karawang.sch.id</p>
        <p class="text-sm opacity-75 mt-2">🕐 Senin - Jumat: 07:30 - 14:00 WIB</p>
      </div>
    </div>

  </div>
</section>

<!-- Filter Script -->
<script>
  function filterCategory(category) {
    const sections = document.querySelectorAll('.category-section');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update button states
    buttons.forEach(btn => {
      btn.classList.remove('active', 'bg-indigo-600', 'text-white');
      btn.classList.add('bg-white', 'text-gray-700');
    });
    
    event.target.classList.remove('bg-white', 'text-gray-700');
    event.target.classList.add('active', 'bg-indigo-600', 'text-white');
    
    // Show/hide sections
    if (category === 'all') {
      sections.forEach(section => {
        section.style.display = 'block';
      });
    } else {
      sections.forEach(section => {
        if (section.dataset.category === category) {
          section.style.display = 'block';
        } else {
          section.style.display = 'none';
        }
      });
    }
    
    // Smooth scroll to first visible section
    setTimeout(() => {
      const firstVisible = document.querySelector('.category-section[style="display: block;"]');
      if (firstVisible && category !== 'all') {
        firstVisible.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }, 100);
  }
</script>

<?php include '../includes/footer.php'; ?>