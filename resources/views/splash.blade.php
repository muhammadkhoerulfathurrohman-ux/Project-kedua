<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BK Profesional | Bimbingan Konseling</title>
    <meta http-equiv="refresh" content="2;url={{ route('login') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" />
    @vite('resources/css/app.css')
    <style>
        .splash-gradient {
            background: linear-gradient(135deg, #6a2be2 0%, #a855f7 50%, #c084fc 100%);
        }
        @keyframes splashFloat {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }
        @keyframes splashFadeScale {
            0% { opacity: 0; transform: scale(0.85) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes splashPulseGlow {
            0%, 100% { box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15); }
            50% { box-shadow: 0 20px 80px rgba(255, 255, 255, 0.25); }
        }
        .animate-splash-float { animation: splashFloat 8s ease-in-out infinite; }
        .animate-splash-fade { animation: splashFadeScale 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .animate-splash-pulse { animation: splashPulseGlow 2s ease-in-out infinite; }
        .animate-splash-delay-1 { animation-delay: 0.15s; }
        .animate-splash-delay-2 { animation-delay: 0.3s; }
        @keyframes bounceDot {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
            40% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="h-screen overflow-hidden splash-gradient relative flex items-center justify-center">
    <!-- Animated background circles -->
    <div class="absolute w-[600px] h-[600px] rounded-full bg-white/5 -top-40 -right-36 animate-splash-float"></div>
    <div class="absolute w-[400px] h-[400px] rounded-full bg-white/4 -bottom-24 -left-24 animate-splash-float" style="animation-delay: -4s;"></div>
    <div class="absolute w-[200px] h-[200px] rounded-full bg-white/3 top-1/4 left-1/4 animate-splash-float" style="animation-delay: -2s;"></div>

    <!-- Content -->
    <div class="text-center z-10 animate-splash-fade">
        <!-- Logo -->
        <div class="w-[120px] h-[120px] bg-white/95 rounded-[32px] flex items-center justify-center mx-auto mb-8 animate-splash-pulse">
            <div class="text-5xl text-primary-500">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>

        <h1 class="text-4xl lg:text-5xl font-black text-white mb-2 tracking-tight">BK Profesional</h1>
        <p class="text-base lg:text-lg text-white/80 font-medium mb-10">Platform bimbingan konseling sekolah</p>

        <!-- Dot Loader -->
        <div class="flex justify-center gap-2.5">
            <div class="w-3 h-3 rounded-full bg-white/60 animate-bounce-dot"></div>
            <div class="w-3 h-3 rounded-full bg-white/60 animate-bounce-dot animate-splash-delay-1"></div>
            <div class="w-3 h-3 rounded-full bg-white/60 animate-bounce-dot animate-splash-delay-2"></div>
        </div>

        <p class="text-white/50 text-sm font-medium mt-6 tracking-widest uppercase">Memuat...</p>
    </div>
</body>
</html>