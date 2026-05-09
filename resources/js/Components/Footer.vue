<template>
    <footer id="pendaftaran" class="bg-gradient-to-br from-emerald-900 to-teal-950 text-emerald-50 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Islamic Quote -->
            <div class="text-center mb-8">
                <p class="text-emerald-300 text-sm italic max-w-2xl mx-auto">
                    "Sebaik-baik kalian adalah yang belajar Al-Qur'an dan mengajarkannya"
                </p>
                <p class="text-emerald-400 text-xs mt-1">- HR. Bukhari</p>
            </div>
            
            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-amber-500 to-yellow-500 rounded-3xl p-8 md:p-12 text-center mb-12 shadow-2xl transform hover:scale-[1.02] transition-all duration-500">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Mari Bergabung Bersama Kami!</h2>
                <p class="text-amber-100 mb-8 text-lg">Kuota kelas terbatas. Segera daftarkan putra-putri Anda sekarang.</p>
                <a href="https://wa.me/6281234567890" target="_blank" 
                   class="inline-flex items-center gap-3 px-8 py-4 bg-white text-emerald-600 font-bold rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                    <span class="text-2xl">📱</span> Hubungi via WhatsApp
                </a>
            </div>

            <!-- Footer Content -->
            <div class="grid md:grid-cols-3 gap-8 mb-8 text-center md:text-left">
                <div>
                    <div class="flex items-center gap-2 justify-center md:justify-start mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-full flex items-center justify-center text-white text-xl">
                            🕌
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">TK Al-Mukaddimah</h3>
                            <p class="text-xs text-emerald-300">Islamic Preschool</p>
                        </div>
                    </div>
                    <p class="text-emerald-300 text-sm">Membentuk generasi Qur'ani yang cerdas, kreatif, dan berakhlak mulia.</p>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-4">Kontak Kami</h4>
                    <p class="text-emerald-300 text-sm">📞 (021) 123456</p>
                    <p class="text-emerald-300 text-sm">📱 +62 812-3456-7890</p>
                    <p class="text-emerald-300 text-sm">✉️ info@tkmukaddimah.sch.id</p>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-4">Alamat</h4>
                    <p class="text-emerald-300 text-sm">Jl. Gusti Hamzah No. 8B</p>
                    <p class="text-emerald-300 text-sm">Kec. Pontianak Kota</p>
                    <p class="text-emerald-300 text-sm">Kalimantan Barat</p>
                </div>
            </div>

            <!-- Copyright dengan Link Admin Tersembunyi -->
            <div class="border-t border-emerald-800 pt-6 text-center text-sm text-emerald-400">
                <p>&copy; {{ new Date().getFullYear() }} TK Al-Mukaddimah. All rights reserved.</p>
                <p class="mt-2 text-xs">
                    <a href="/admin" class="hover:text-amber-400 transition-colors">🔐 Portal Admin</a>
                </p>
            </div>
        </div>
    </footer>
</template>