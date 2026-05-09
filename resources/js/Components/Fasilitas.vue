<script setup>
defineProps({ dataFasilitas: Array });
</script>

<template>
    <section id="fasilitas" class="py-20 bg-gradient-to-br from-amber-50 to-yellow-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-amber-500 font-semibold text-sm uppercase tracking-wide">🏫 Fasilitas Lengkap</span>
                <h3 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-amber-600 to-yellow-600 bg-clip-text text-transparent mt-2">
                    Fasilitas Kami
                </h3>
                <p class="text-gray-500 mt-4">Lingkungan nyaman dan aman untuk mendukung proses belajar mengajar</p>
            </div>

            <div v-if="!dataFasilitas || dataFasilitas.length === 0" class="text-center text-gray-400">
                Belum ada data fasilitas.
            </div>
            
            <div v-else class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div v-for="f in dataFasilitas" :key="f.id" 
                     class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-amber-100">
                    <div class="text-5xl mb-4">{{ f.icon || '🎨' }}</div>
                    <h4 class="font-bold text-lg text-gray-800 mb-2">{{ f.name }}</h4>
                    <p class="text-gray-500 text-sm">{{ f.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>