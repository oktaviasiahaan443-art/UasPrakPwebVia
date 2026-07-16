<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIREGA - Sistem Reservasi Lapangan Futsal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-gradient-start: #4F46E5;
            --primary-gradient-end: #7C3AED;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-gradient-start) 0%, var(--primary-gradient-end) 100%);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .animate-pulse-slow {
            animation: pulseSlow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulseSlow {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        
        .shadow-glow {
            box-shadow: 0 0 30px rgba(79, 70, 229, 0.3);
        }
        
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gradient-primary text-white shadow-2xl shadow-indigo-500/30 relative overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 bg-pattern opacity-10"></div>
        
        <div class="container mx-auto px-4 py-4 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <!-- Brand -->
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg shadow-black/20">
                        <span class="text-3xl transform rotate-12">⚽</span>
                    </div>
                    <div class="flex flex-col">
                        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight flex items-center gap-2">
                            SIREGA
                            <span class="text-xs font-medium bg-white/20 px-2 py-0.5 rounded-full animate-pulse-slow">
                                Premium
                            </span>
                        </h1>
                        <span class="text-xs opacity-80 font-light hidden md:block">Sistem Reservasi Lapangan Futsal</span>
                    </div>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                    @auth
                        <div class="flex flex-col md:flex-row items-center gap-3 w-full md:w-auto">
                            <!-- User Info -->
                            <div class="flex items-center gap-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-2xl shadow-lg shadow-black/10 w-full md:w-auto justify-center md:justify-start">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-400 to-orange-400 flex items-center justify-center text-sm font-bold text-gray-800 shadow-lg">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div class="flex flex-col items-start">
                                    <span class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</span>
                                    <span class="text-[10px] opacity-75 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 inline-block"></span>
                                        {{ Auth::user()->role == 'admin_lapangan' ? 'Admin' : 'Member' }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Logout Button -->
                            <form action="{{ route('logout') }}" method="POST" class="w-full md:w-auto">
                                @csrf
                                <button type="submit" class="w-full md:w-auto bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white px-5 py-2.5 rounded-2xl transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shadow-black/10 hover:shadow-xl hover:scale-105 border border-white/10">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="font-medium">Logout</span>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mx-auto px-4 mt-6">
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 p-5 rounded-2xl shadow-xl shadow-green-500/10 mb-4 transition-all duration-500 transform hover:scale-[1.01]" role="alert">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                        <span class="text-3xl">✅</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-green-700 text-lg">Berhasil!</p>
                        <p class="text-green-600 leading-relaxed">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-400 hover:text-green-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-800 p-5 rounded-2xl shadow-xl shadow-red-500/10 mb-4 transition-all duration-500 transform hover:scale-[1.01]" role="alert">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                        <span class="text-3xl">❌</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-red-700 text-lg">Gagal!</p>
                        <p class="text-red-600 leading-relaxed">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-400 hover:text-red-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-l-4 border-amber-500 text-amber-800 p-5 rounded-2xl shadow-xl shadow-amber-500/10 mb-4 transition-all duration-500" role="alert">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-amber-500/20 flex items-center justify-center">
                        <span class="text-3xl">⚠️</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-amber-700 text-lg">Terjadi Kesalahan:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-amber-600">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-amber-400 hover:text-amber-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Content -->
    <main class="container mx-auto px-4 py-8">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl shadow-gray-200/50 p-6 md:p-8 border border-white/50">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white/80 backdrop-blur-sm border-t border-gray-200/50 mt-12">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">⚽</span>
                    <span class="text-gray-600 text-sm font-medium">SIREGA</span>
                    <span class="text-gray-400 text-sm">|</span>
                    <span class="text-gray-500 text-sm">Sistem Reservasi Lapangan Futsal</span>
                </div>
                <div class="text-gray-500 text-sm flex items-center gap-4">
                    <span>© {{ date('Y') }} All Rights Reserved</span>
                    <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                    <span class="text-gray-400">v2.0</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Script untuk auto close flash message -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto close flash messages after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('[role="alert"]');
                alerts.forEach(alert => {
                    alert.style.transition = 'all 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        alert.remove();
                    }, 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>