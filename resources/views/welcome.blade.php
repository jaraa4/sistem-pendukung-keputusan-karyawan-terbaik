<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Pemilihan Karyawan Terbaik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: #0f172a; 
            overflow-x: hidden;
        }

        /* Gradient Blob Backgrounds */
        .blob {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.6;
            animation: pulse 8s infinite alternate;
        }
        
        .blob-1 {
            top: -10%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            border-radius: 50%;
        }
        
        .blob-2 {
            bottom: -20%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, #db2777, #7c3aed);
            border-radius: 50%;
            animation-delay: 2s;
        }

        @keyframes pulse {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.1) translate(20px, -20px); }
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Gradient Text */
        .text-gradient {
            background: linear-gradient(to right, #60a5fa, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="text-slate-200 antialiased min-h-screen relative flex flex-col selection:bg-indigo-500 selection:text-white">

    <!-- Background Blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <!-- Navigation -->
    <nav class="relative z-10 py-6 px-8 flex justify-between items-center fade-in-up">
        <div class="flex items-center space-x-2">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                <i class="fas fa-layer-group text-white text-xl"></i>
            </div>
            <span class="text-xl font-bold tracking-wide text-white">SPK<span class="font-light text-slate-400">Pro</span></span>
        </div>
        <div>
            @auth
                <a href="{{ route('spk.index') }}" class="px-6 py-2.5 rounded-full text-sm font-medium bg-white/10 hover:bg-white/20 border border-white/10 backdrop-blur-md transition-all duration-300">
                    Masuk ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full text-sm font-medium bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white shadow-lg shadow-indigo-500/25 transition-all duration-300 hover:scale-105 inline-block">
                    Login
                </a>
            @endauth
        </div>
    </nav>

    <!-- Main Hero Content -->
    <main class="flex-grow flex items-center justify-center relative z-10 px-4 pt-10 pb-24">
        <div class="max-w-4xl mx-auto text-center">
            
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-slate-800/50 border border-slate-700/50 backdrop-blur-sm mb-8 fade-in-up delay-100">
                <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-medium text-slate-300 tracking-wider uppercase">Sistem Pendukung Keputusan V1.0</span>
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6 fade-in-up delay-200 leading-tight">
                Tentukan Karyawan <br />
                <span class="text-gradient">Terbaik Secara Akurat</span>
            </h1>
            
            <p class="text-lg md:text-xl text-slate-400 mb-10 max-w-2xl mx-auto font-light leading-relaxed fade-in-up delay-300">
                Tingkatkan objektivitas manajemen SDM Anda menggunakan perpaduan algoritma <strong class="text-white font-medium">SAW</strong> (Simple Additive Weighting) dan <strong class="text-white font-medium">TOPSIS</strong> untuk menghasilkan perankingan yang presisi.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6 fade-in-up delay-300">
                @auth
                    <a href="{{ route('spk.index') }}" class="group relative px-8 py-4 w-full sm:w-auto rounded-full bg-white text-slate-900 font-bold text-lg overflow-hidden transition-transform hover:scale-105 shadow-[0_0_40px_rgba(255,255,255,0.3)]">
                        <span class="relative z-10 flex items-center justify-center">
                            Buka Dashboard <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="group relative px-8 py-4 w-full sm:w-auto rounded-full bg-white text-slate-900 font-bold text-lg overflow-hidden transition-transform hover:scale-105 shadow-[0_0_40px_rgba(255,255,255,0.3)]">
                        <span class="relative z-10 flex items-center justify-center">
                            Mulai Analisis <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </a>
                @endauth
                
                <a href="#features" class="px-8 py-4 w-full sm:w-auto rounded-full text-slate-300 font-medium text-lg hover:text-white transition-colors flex items-center justify-center group">
                    Pelajari Fitur <i class="fas fa-chevron-down ml-2 opacity-50 group-hover:opacity-100 group-hover:translate-y-1 transition-all"></i>
                </a>
            </div>
        </div>
    </main>

    <!-- Features Section (Glass Cards) -->
    <section id="features" class="relative z-10 max-w-6xl mx-auto px-4 pb-24 fade-in-up delay-300">
        <div class="grid md:grid-cols-3 gap-6">
            
            <div class="glass-card p-8 rounded-3xl transition-transform hover:-translate-y-2 duration-300 group">
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 flex items-center justify-center mb-6 group-hover:bg-indigo-500/40 transition-colors">
                    <i class="fas fa-balance-scale text-indigo-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Metode Hybrid</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Menggabungkan pembobotan kriteria yang fleksibel dari SAW dengan pencarian jarak solusi ideal dari TOPSIS.
                </p>
            </div>

            <div class="glass-card p-8 rounded-3xl transition-transform hover:-translate-y-2 duration-300 group">
                <div class="w-12 h-12 rounded-2xl bg-fuchsia-500/20 flex items-center justify-center mb-6 group-hover:bg-fuchsia-500/40 transition-colors">
                    <i class="fas fa-bolt text-fuchsia-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Real-time Kalkulasi</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Setiap perubahan data karyawan atau absensi akan langsung memicu perhitungan ulang matriks secara instan.
                </p>
            </div>

            <div class="glass-card p-8 rounded-3xl transition-transform hover:-translate-y-2 duration-300 group">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center mb-6 group-hover:bg-emerald-500/40 transition-colors">
                    <i class="fas fa-shield-alt text-emerald-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Sistem Terpusat</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Semua data tersimpan aman dalam database lokal Anda, terproteksi oleh sistem Autentikasi yang solid.
                </p>
            </div>

        </div>
    </section>

    <!-- Footer Credit -->
    <footer class="relative z-10 w-full py-6 mt-auto border-t border-white/5 bg-slate-900/30 backdrop-blur-sm">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p class="text-sm text-slate-500 font-medium tracking-wide">
                Dikembangkan oleh <span class="text-indigo-400 font-semibold">Zahra zaskia aulia putri</span> &copy; {{ date('Y') }}
            </p>
        </div>
    </footer>

</body>
</html>
