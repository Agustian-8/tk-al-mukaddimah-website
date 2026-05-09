<script setup>
import { ref } from 'vue';

defineProps({ 
    galleries: Array 
});

const selectedImage = ref(null);

const openLightbox = (imagePath) => {
    selectedImage.value = imagePath;
};

const closeLightbox = () => {
    selectedImage.value = null;
};
</script>

<template>
    <section id="galeri" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-emerald-500 font-semibold text-sm uppercase tracking-wide">📸 Momen Bahagia</span>
                <h3 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent mt-2">
                    Galeri Kegiatan
                </h3>
                <p class="text-gray-500 mt-4">Dokumentasi kegiatan belajar dan bermain anak-anak kami</p>
            </div>

            <div v-if="!galleries || galleries.length === 0" class="text-center py-12">
                <div class="text-6xl mb-4">📸</div>
                <p class="text-gray-400 text-lg">Belum ada foto galeri.</p>
            </div>
            
            <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div v-for="g in galleries" :key="g.id" 
                     @click="openLightbox(g.image_path)"
                     class="relative group cursor-pointer overflow-hidden rounded-2xl shadow-md hover:shadow-xl transition-all duration-300">
                    <img :src="'/storage/' + g.image_path" 
                         :alt="g.title"
                         class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-emerald-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    </div>
                    <div v-if="g.title" class="absolute bottom-2 left-2 bg-emerald-600/80 rounded-full px-2 py-0.5 text-white text-xs">
                        {{ g.title }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div v-if="selectedImage" @click="closeLightbox" 
             class="fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4 cursor-pointer">
            <img :src="'/storage/' + selectedImage" 
                 class="max-w-full max-h-full rounded-2xl shadow-2xl">
        </div>
    </section>
</template>