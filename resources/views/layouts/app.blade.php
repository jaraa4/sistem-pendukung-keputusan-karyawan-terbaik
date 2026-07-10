<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Karyawan Terbaik - @yield('title', 'SAW & TOPSIS')</title>
    <!-- Menggunakan TailwindCSS CDN untuk Styling -->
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
            opacity: 0.5;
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
            background: rgba(30, 41, 59, 0.6);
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
    </style>
</head>
<body class="text-slate-200 antialiased min-h-screen pb-12 relative">

<!-- Background Blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2 fixed"></div>

<!-- Navbar -->
<nav class="relative z-10 bg-slate-900/50 backdrop-blur-md border-b border-white/10 text-white shadow-lg mb-8">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <a href="{{ route('landing') }}" class="font-bold text-xl flex items-center group">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 mr-2 group-hover:scale-105 transition">
                        <i class="fas fa-layer-group text-white text-sm"></i>
                    </div>
                    SPK<span class="font-light text-slate-400">Pro</span>
                </a>
            </div>
            <div class="flex items-center space-x-1">
                <a href="{{ route('spk.index') }}" class="hover:bg-white/10 px-3 py-2 rounded-lg transition {{ request()->routeIs('spk.index') ? 'bg-white/10 font-semibold' : 'text-slate-300' }}">
                    <i class="fas fa-chart-line mr-1"></i> Dashboard SPK
                </a>
                <a href="{{ route('karyawan.index') }}" class="hover:bg-white/10 px-3 py-2 rounded-lg transition {{ request()->routeIs('karyawan.*') ? 'bg-white/10 font-semibold' : 'text-slate-300' }}">
                    <i class="fas fa-users mr-1"></i> Data Karyawan
                </a>
                <a href="{{ route('kriteria.index') }}" class="hover:bg-white/10 px-3 py-2 rounded-lg transition {{ request()->routeIs('kriteria.*') ? 'bg-white/10 font-semibold' : 'text-slate-300' }}">
                    <i class="fas fa-list mr-1"></i> Kriteria
                </a>
            </div>
            <div class="flex items-center space-x-4 border-l border-white/10 pl-4 ml-2">
                <span class="text-sm font-medium text-slate-300"><i class="fas fa-user-circle mr-1 text-indigo-400"></i> {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="text-sm bg-rose-500/20 text-rose-300 hover:bg-rose-500 hover:text-white border border-rose-500/30 px-3 py-1.5 rounded-lg transition shadow-sm flex items-center">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="max-w-6xl mx-auto px-4 relative z-10">
    @if(session('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>
