<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Hero from '@/Components/Hero.vue';
import Program from '@/Components/Program.vue';
import Fasilitas from '@/Components/Fasilitas.vue';
import Galeri from '@/Components/Galeri.vue';
import Guru from '@/Components/Guru.vue';
import Testimoni from '@/Components/Testimoni.vue';
import Footer from '@/Components/Footer.vue';

defineProps({
    programs: Array,
    galleries: Array,
    dataFasilitas: Array,
    dataGuru: Array,
    dataTestimoni: Array,
});
</script>

<template>
    <Head title="Beranda | TK Al-Mukaddimah" />

    <div class="min-h-screen bg-gradient-islamic font-sans text-gray-800 scroll-smooth">
        <Navbar />
        <Hero />
        <Program :programs="programs" />
        <Fasilitas :dataFasilitas="dataFasilitas" />
        <Galeri :galleries="galleries" />
        <Guru :dataGuru="dataGuru" />
        <Testimoni :dataTestimoni="dataTestimoni" />
        <Footer />
    </div>
</template>