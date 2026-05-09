<script setup>
defineProps({ dataGuru: Array });
</script>

<template>
    <section id="guru" class="py-20 bg-gradient-to-br from-emerald-50 to-teal-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-emerald-500 font-semibold text-sm uppercase tracking-wide">👩‍🏫 Tim Profesional</span>
                <h3 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent mt-2">
                    Guru & Staf Kami
                </h3>
                <p class="text-gray-500 mt-4">Didampingi oleh guru-guru yang berkompeten, berpengalaman, dan penuh kasih sayang</p>
            </div>

            <div v-if="dataGuru.length === 0" class="text-center text-gray-400">
                Belum ada data guru.
            </div>
            
            <div v-else class="flex flex-wrap justify-center gap-8">
                <div v-for="g in dataGuru" :key="g.id" 
                     class="group w-72 bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 text-center border border-emerald-100">
                    <div class="relative mb-4 inline-block">
                        <img v-if="g.image_path" 
                             :src="'/storage/' + g.image_path" 
                             class="w-36 h-36 rounded-full object-cover shadow-md border-4 border-white group-hover:border-emerald-400 transition-all duration-300">
                        <div v-else class="w-36 h-36 rounded-full bg-gradient-to-br from-emerald-200 to-teal-200 flex items-center justify-center text-5xl shadow-md border-4 border-white group-hover:border-emerald-400 transition-all duration-300">
                            👩‍🏫
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white shadow-md">
                            ⭐
                        </div>
                    </div>
                    <h4 class="font-bold text-xl text-gray-800 mb-1">{{ g.name }}</h4>
                    <p class="text-emerald-600 font-medium">{{ g.role }}</p>
                </div>
            </div>
        </div>
    </section>
</template>