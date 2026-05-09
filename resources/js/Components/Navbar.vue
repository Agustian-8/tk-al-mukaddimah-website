<script setup>
import { ref } from 'vue';

const isOpen = ref(false);
</script>

<template>
    <nav class="bg-white/90 backdrop-blur-md shadow-lg sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                        TK
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-r from-sky-700 to-sky-500 bg-clip-text text-transparent">
                        TK Al-Mukaddimah
                    </h1>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex gap-8 font-medium">
                    <a v-for="item in ['Beranda', 'Program', 'Fasilitas', 'Galeri', 'Guru', 'Pendaftaran']" 
                       :key="item"
                       :href="`#${item.toLowerCase()}`" 
                       class="text-gray-600 hover:text-yellow-500 transition-all duration-300 hover:scale-105">
                        {{ item }}
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="isOpen = !isOpen" class="md:hidden p-2 rounded-lg hover:bg-sky-50 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div v-if="isOpen" class="md:hidden bg-white/95 backdrop-blur-md border-t">
            <div class="px-4 py-3 space-y-2">
                <a v-for="item in ['Beranda', 'Program', 'Fasilitas', 'Galeri', 'Guru', 'Pendaftaran']" 
                   :key="item"
                   :href="`#${item.toLowerCase()}`" 
                   @click="isOpen = false"
                   class="block py-2 text-gray-600 hover:text-yellow-500 transition">
                    {{ item }}
                </a>
            </div>
        </div>
    </nav>
</template>