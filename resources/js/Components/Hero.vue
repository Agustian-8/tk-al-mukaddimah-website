<template>
    <header id="beranda" class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-sky-50 to-amber-50 py-20 lg:py-32">
        <!-- Background Islamic Pattern -->
        <div class="absolute inset-0 bg-islamic-pattern"></div>
        <div class="absolute inset-0 bg-star-pattern"></div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-20 left-10 w-40 h-40 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
        <div class="absolute bottom-20 right-10 w-40 h-40 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float-slow"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <!-- Konten Kiri -->
                <div class="md:w-1/2 text-center md:text-left animate-fade-in-up">
                    <!-- Bismillah -->
                    <p class="text-emerald-600 text-base mb-3 font-arabic tracking-wide">بِسْمِ ٱللَّٰهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ</p>
                    
                    <span class="inline-block py-2 px-4 rounded-full bg-emerald-100 text-emerald-800 text-sm font-semibold mb-4 shadow-md hover:scale-105 transition-transform">
                        🕌 Penerimaan Siswa Baru 1447 H / 2026 M Dibuka!
                    </span>
                    
                    <h2 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent tracking-tight mb-6 leading-tight">
                        Tempat Terbaik Untuk
                        <span class="bg-gradient-to-r from-amber-500 to-yellow-500 bg-clip-text text-transparent">
                            Langkah Pertama
                        </span>
                        Si Kecil
                    </h2>
                    
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Bermain, belajar, dan tumbuh bersama di lingkungan yang <span class="font-semibold text-emerald-600">Islami</span>, 
                        aman, ceria, dan berlandaskan Al-Qur'an & Sunnah.
                    </p>
                    
                    <div class="flex gap-4 justify-center md:justify-start flex-wrap">
                        <a href="#pendaftaran" 
                           class="px-8 py-4 bg-gradient-to-r from-emerald-600 to-teal-500 text-white font-bold rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center gap-2">
                            <span>🕌</span> Daftar Sekarang
                        </a>
                        <a href="#program" 
                           class="px-8 py-4 bg-white text-emerald-600 font-bold rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center gap-2 border border-emerald-200">
                            <span>📖</span> Lihat Program
                        </a>
                    </div>
                </div>

                <!-- Gambar Kanan -->
                <div class="md:w-1/2 animate-fade-in-up animation-delay-200">
                    <div class="relative group">
                        <div class="absolute -inset-4 bg-gradient-to-r from-emerald-400 to-amber-400 rounded-[3rem] blur-xl opacity-50 group-hover:opacity-75 transition duration-500"></div>
                        <div class="relative w-full h-96 bg-white rounded-[3rem] shadow-2xl overflow-hidden transform group-hover:scale-105 transition duration-500">
                            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=1000&auto=format&fit=crop" 
                                 class="w-full h-full object-cover" 
                                 alt="Anak Belajar Islami">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/30 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 bg-white/90 rounded-full px-3 py-1 text-xs text-emerald-700">
                                📖 Belajar Al-Qur'an
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<style scoped>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out forwards;
    opacity: 0;
}

.animation-delay-200 {
    animation-delay: 0.2s;
}
</style>