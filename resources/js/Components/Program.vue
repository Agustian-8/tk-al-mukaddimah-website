<script setup>
defineProps({ programs: Array });
</script>

<template>
    <section id="program" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-emerald-500 font-semibold text-sm uppercase tracking-wide animate-wave">📖 Program Unggulan</span>
                <h3 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent mt-2">
                    Program Belajar Kami
                </h3>
                <p class="text-gray-500 mt-4 max-w-2xl mx-auto">Membentuk generasi Qur'ani yang cerdas, kreatif, dan berakhlak mulia</p>
            </div>

            <div v-if="programs.length === 0" class="text-center text-gray-400">Belum ada program.</div>
            
            <div v-else class="grid md:grid-cols-3 gap-8">
                <div v-for="(p, index) in programs" :key="p.id" 
                     class="group card-islamic p-8 transition-all duration-500 hover:-translate-y-3"
                     :style="{ animationDelay: `${index * 0.1}s` }">
                    
                    <div class="relative z-10">
                        <div class="text-5xl mb-4 bg-gradient-to-br from-emerald-100 to-teal-100 w-20 h-20 rounded-2xl flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                            {{ p.icon || '📖' }}
                        </div>
                        <h4 class="text-2xl font-bold mb-3 text-gray-800 group-hover:text-emerald-600 transition-colors">{{ p.title }}</h4>
                        <p class="text-gray-600 leading-relaxed">{{ p.description }}</p>
                        <div class="mt-4 text-emerald-500 text-sm font-semibold">Selengkapnya →</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>