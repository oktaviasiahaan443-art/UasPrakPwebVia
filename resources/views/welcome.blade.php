<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIREGA - Sistem Reservasi Lapangan Futsal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-start: #4F46E5;
            --primary-end: #7C3AED;
        }
        
        .bg-gradient-hero {
            background: linear-gradient(135deg, var(--primary-start) 0%, var(--primary-end) 100%);
            position: relative;
            overflow: hidden;
        }
        
        .bg-gradient-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 20s ease-in-out infinite;
        }
        
        .bg-gradient-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            animation: float 25s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
        }
        
        .feature-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(229, 231, 235, 0.5);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
            border-color: rgba(79, 70, 229, 0.3);
        }
        
        .feature-icon {
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(-5deg);
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            pointer-events: none;
        }
        
        .shape {
            position: absolute;
            opacity: 0.08;
            border-radius: 50%;
            background: white;
        }
        
        .shape-1 {
            width: 100px;
            height: 100px;
            top: 10%;
            left: 5%;
            animation: float 15s ease-in-out infinite;
        }
        
        .shape-2 {
            width: 150px;
            height: 150px;
            bottom: 15%;
            right: 8%;
            animation: float 18s ease-in-out infinite reverse;
        }
        
        .shape-3 {
            width: 70px;
            height: 70px;
            top: 50%;
            left: 50%;
            animation: float 12s ease-in-out infinite 2s;
        }
        
        .btn-glow {
            transition: all 0.3s ease;
        }
        
        .btn-glow:hover {
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        
        .btn-outline-glow:hover {
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.15);
            transform: scale(1.05);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .pulse-ring {
            animation: pulseRing 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulseRing {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.4);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(79, 70, 229, 0);
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="bg-gradient-hero min-h-screen flex items-center relative">
        <!-- Floating Shapes -->
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        
        <!-- Decorative elements -->
        <div class="absolute top-20 right-20 text-7xl opacity-10 select-none">⚽</div>
        <div class="absolute bottom-20 left-20 text-7xl opacity-10 select-none">🏟️</div>
        
        <div class="container mx-auto px-4 py-12 hero-content">
            <div class="max-w-4xl mx-auto text-center text-white">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full mb-8 border border-white/20 pulse-ring">
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-sm font-medium">Sistem Reservasi Modern</span>
                </div>
                
                <div class="text-7xl md:text-8xl mb-6 transform hover:scale-110 transition-transform duration-500 cursor-default">⚽</div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold mb-4 tracking-tight">
                    SIREGA
                    <span class="block text-2xl md:text-3xl font-light mt-2 opacity-90">Sistem Reservasi Lapangan Futsal</span>
                </h1>
                
                <div class="w-24 h-1 bg-white/30 mx-auto my-6 rounded-full"></div>
                
                <p class="text-xl md:text-2xl font-light mb-8 opacity-95 max-w-2xl mx-auto leading-relaxed">
                    Mudah, Cepat, dan Terpercaya
                </p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('login') }}" 
                       class="btn-glow bg-white text-indigo-700 hover:bg-gray-50 px-10 py-4 rounded-2xl font-bold transition-all duration-300 shadow-2xl shadow-black/20 flex items-center justify-center gap-2 group">
                        <span>🚀</span>
                        <span>Login Sekarang</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="#fitur" 
                       class="btn-outline-glow border-2 border-white/80 hover:bg-white/10 backdrop-blur-sm px-10 py-4 rounded-2xl font-semibold transition-all duration-300 flex items-center justify-center gap-2">
                        <span>✨</span>
                        <span>Lihat Fitur</span>
                        <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto mt-12 pt-8 border-t border-white/20">
                    <div>
                        <div class="text-2xl font-bold">100+</div>
                        <div class="text-xs opacity-75">Reservasi</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">24/7</div>
                        <div class="text-xs opacity-75">Akses</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">⭐ 4.9</div>
                        <div class="text-xs opacity-75">Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fitur Section -->
    <div id="fitur" class="py-20 bg-gradient-to-br from-gray-50 via-white to-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-bold px-4 py-2 rounded-full mb-4">FITUR UNGGULAN</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                    Kenapa Memilih <span class="gradient-text">SIREGA</span>?
                </h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Solusi lengkap untuk manajemen reservasi lapangan futsal</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Fitur 1 -->
                <div class="bg-white rounded-2xl shadow-lg shadow-gray-100/50 p-8 feature-card">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-3xl mb-5 feature-icon shadow-lg shadow-indigo-500/30">
                        🏟️
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Kelola Lapangan</h3>
                    <p class="text-gray-500 leading-relaxed">Admin dapat menambah, mengedit, dan menghapus data lapangan dengan mudah dan cepat</p>
                    <div class="mt-4 flex items-center text-indigo-600 text-sm font-medium">
                        <span>Fitur Admin</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Fitur 2 -->
                <div class="bg-white rounded-2xl shadow-lg shadow-gray-100/50 p-8 feature-card">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-3xl mb-5 feature-icon shadow-lg shadow-emerald-500/30">
                        📝
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Reservasi Online</h3>
                    <p class="text-gray-500 leading-relaxed">Member dapat melakukan reservasi kapan saja dan dimana saja dengan mudah</p>
                    <div class="mt-4 flex items-center text-emerald-600 text-sm font-medium">
                        <span>Fitur Member</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Fitur 3 -->
                <div class="bg-white rounded-2xl shadow-lg shadow-gray-100/50 p-8 feature-card">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-3xl mb-5 feature-icon shadow-lg shadow-amber-500/30">
                        💰
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Perhitungan Otomatis</h3>
                    <p class="text-gray-500 leading-relaxed">Harga dihitung otomatis dengan diskon weekend dan durasi bermain</p>
                    <div class="mt-4 flex items-center text-amber-600 text-sm font-medium">
                        <span>Smart System</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Fitur 4 -->
                <div class="bg-white rounded-2xl shadow-lg shadow-gray-100/50 p-8 feature-card">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-3xl mb-5 feature-icon shadow-lg shadow-green-500/30">
                        ✅
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Verifikasi Transfer</h3>
                    <p class="text-gray-500 leading-relaxed">Admin dapat memverifikasi bukti transfer pembayaran dengan cepat</p>
                    <div class="mt-4 flex items-center text-green-600 text-sm font-medium">
                        <span>Fitur Admin</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Fitur 5 -->
                <div class="bg-white rounded-2xl shadow-lg shadow-gray-100/50 p-8 feature-card">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center text-3xl mb-5 feature-icon shadow-lg shadow-purple-500/30">
                        📊
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">History Reservasi</h3>
                    <p class="text-gray-500 leading-relaxed">Member dapat melihat riwayat reservasi yang pernah dilakukan</p>
                    <div class="mt-4 flex items-center text-purple-600 text-sm font-medium">
                        <span>Fitur Member</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
                
                <!-- Fitur 6 -->
                <div class="bg-white rounded-2xl shadow-lg shadow-gray-100/50 p-8 feature-card">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center text-3xl mb-5 feature-icon shadow-lg shadow-rose-500/30">
                        📋
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manajemen Status</h3>
                    <p class="text-gray-500 leading-relaxed">Admin dapat mengubah status reservasi dengan mudah dan cepat</p>
                    <div class="mt-4 flex items-center text-rose-600 text-sm font-medium">
                        <span>Fitur Admin</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-16">
        <div class="container mx-auto px-4 text-center text-white">
            <h3 class="text-3xl md:text-4xl font-bold mb-4">Siap Untuk Bermain Futsal?</h3>
            <p class="text-lg opacity-90 mb-8 max-w-2xl mx-auto">Reservasi lapangan sekarang dan nikmati permainan yang menyenangkan</p>
            <a href="{{ route('login') }}" 
               class="inline-flex items-center gap-3 bg-white text-indigo-700 hover:bg-gray-50 px-10 py-4 rounded-2xl font-bold transition-all duration-300 shadow-2xl shadow-black/20 hover:shadow-black/30 hover:scale-105">
                <span>⚡</span>
                <span>Mulai Reservasi</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3">
                    <span class="text-3xl">⚽</span>
                    <div>
                        <p class="text-xl font-bold">SIREGA</p>
                        <p class="text-xs opacity-50">Sistem Reservasi Lapangan Futsal</p>
                    </div>
                </div>
                
                <div class="flex flex-col md:flex-row items-center gap-4 text-sm">
                    <a href="#" class="opacity-75 hover:opacity-100 transition">Tentang</a>
                    <span class="hidden md:inline opacity-25">|</span>
                    <a href="#" class="opacity-75 hover:opacity-100 transition">Kebijakan</a>
                    <span class="hidden md:inline opacity-25">|</span>
                    <a href="#" class="opacity-75 hover:opacity-100 transition">Kontak</a>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-sm opacity-50">© {{ date('Y') }} SIREGA - Sistem Reservasi Lapangan Futsal</p>
                <p class="text-xs opacity-30 mt-1">Dibangun dengan Laravel 12</p>
            </div>
        </div>
    </footer>
</body>
</html>