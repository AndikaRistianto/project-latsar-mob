<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BMKG Meteorologi Maritim</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            bmkgblue: '#0098D7',
            bmkgdark: '#004E89',
            oceangreen: '#00B4D8',
            waveblue: '#CAF0F8',
          },
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
        },
      },
    };
  </script>

  <style>
    /* Ombak bergerak naik turun */
    .wave {
      position: relative;
      width: 100%;
      height: 100px;
      background: linear-gradient(to top, #0098D7, #00B4D8);
      border-radius: 50% 50% 0 0;
      overflow: hidden;
      animation: waveUpDown 4s ease-in-out infinite alternate;
    }
    .wave::before {
      content: "";
      position: absolute;
      width: 200%;
      height: 100%;
      top: 0;
      left: -50%;
      background: radial-gradient(circle at 50% 40%, rgba(255,255,255,0.3) 20%, transparent 60%);
      border-radius: 50% 50% 0 0;
      opacity: 0.4;
      animation: waveMove 8s linear infinite;
    }

    @keyframes waveMove {
      0% { transform: translateX(0); }
      100% { transform: translateX(50%); }
    }

    @keyframes waveUpDown {
      0% { transform: translateY(0); }
      100% { transform: translateY(-20px); }
    }

    /* Gradasi teks kontras lembut */
    .text-gradient {
      background: linear-gradient(to right, #005F99, #0098D7, #005F99);
      /* #3FC1E5 */
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
  </style>
</head>

<body class="bg-gradient-to-b from-waveblue via-white to-waveblue font-sans text-gray-800 flex flex-col min-h-screen">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto flex justify-between items-center px-6 py-3">
      <div class="flex items-center space-x-3">
        <img src="{{ asset('images/logo-bmkg.png') }}" alt="BMKG Logo" class="w-9 h-11">
        <span class="font-semibold text-bmkgdark text-lg">BMKG Meteorologi Maritim</span>
      </div>

      @if (Route::has('login'))
        <div class="space-x-4 text-sm font-medium text-bmkgdark">
          @auth
            <a href="{{ url('/dashboard') }}" class="hover:text-bmkgblue transition">Dashboard</a>
          @else
            <a href="{{ route('login') }}" class="hover:text-bmkgblue transition">Login</a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="hover:text-bmkgblue transition">Register</a>
            @endif
          @endauth
        </div>
      @endif
    </div>
  </header>

  <!-- Hero Section -->
  <main class="flex-1 flex flex-col justify-center items-center text-center px-6 py-16 relative z-10">
    <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">
      Sistem Manajemen Proyek<br>
      <span class="text-gradient">Meteorologi Maritim</span>
    </h1>

    <p class="text-gray-600 max-w-2xl mb-10 text-base md:text-lg">
      Kelola tugas, kolaborasi, dan pelaporan dalam mendukung kegiatan operasional maritim BMKG.
    </p>

    <!-- Fitur -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mb-12">
      <div class="bg-white/90 border border-blue-100 rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="font-semibold text-bmkgdark mb-2">📋 Tugas</div>
        <p class="text-sm text-gray-600">Buat dan pantau tugas operasional meteorologi maritim dengan prioritas dan tenggat waktu yang jelas.</p>
      </div>

      <div class="bg-white/90 border border-blue-100 rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="font-semibold text-bmkgdark mb-2">🧩 Kolaborasi</div>
        <p class="text-sm text-gray-600">Bekerja bersama dalam satu platform dengan pembaruan yang real time.</p>
      </div>

      <div class="bg-white/90 border border-blue-100 rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="font-semibold text-bmkgdark mb-2">📈 Pelaporan</div>
        <p class="text-sm text-gray-600">Pantau kemajuan proyek operasional meteorologi maritim dengan grafik dan laporan sederhana.</p>
      </div>
    </div>

    <!-- Tombol Admin -->
    <a href="{{ url('/admin') }}" 
       class="bg-gradient-to-r from-bmkgblue to-oceangreen hover:from-bmkgdark hover:to-bmkgblue text-white font-semibold py-2.5 px-8 rounded-lg shadow-lg transition-all duration-300 transform hover:scale-105">
       Masuk
    </a>
    <p class="mt-2 text-xs text-gray-500">Akses dashboard pengelolaan proyek maritim</p>
  </main>

  <!-- Ombak -->
  <div class="wave z-0"></div>

  <!-- Footer -->
  <footer class="bg-bmkgdark text-white py-4 text-center text-sm mt-auto">
    <p>© {{ date('Y') }} Badan Meteorologi, Klimatologi, dan Geofisika (BMKG) - Direktorat Meteorologi Maritim</p>
  </footer>

</body>
</html>
