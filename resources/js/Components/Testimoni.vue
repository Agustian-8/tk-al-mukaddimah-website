<script setup>
defineProps({ dataTestimoni: Array });

const getInitial = (name) => {
    if (!name) return '👪';
    return name.charAt(0).toUpperCase();
};

const formatDate = (date) => {
    if (!date) return 'Baru-baru ini';
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>

<template>
    <section id="testimoni" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-emerald-500 font-semibold text-sm uppercase tracking-wide animate-wave">💬 Kata Mereka</span>
                <h3 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent mt-2">
                    Testimoni Orang Tua
                </h3>
                <p class="text-gray-500 mt-4">Apa kata mereka tentang pengalaman belajar di TK Al-Mukaddimah</p>
            </div>

            <div v-if="!dataTestimoni || dataTestimoni.length === 0" class="text-center py-12">
                <div class="text-6xl mb-4">💬</div>
                <p class="text-gray-400 text-lg">Belum ada testimoni.</p>
                <p class="text-gray-400 text-sm">Jadilah yang pertama memberikan testimoni!</p>
            </div>
            
            <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="(t, index) in dataTestimoni" :key="t.id" 
                     class="group bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl p-6 shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 animate-fade-in-up"
                     :style="{ animationDelay: `${index * 0.1}s` }">
                    
                    <div class="flex items-center gap-4 mb-4">
                        <div class="relative">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-emerald-400 to-teal-400 flex items-center justify-center text-white text-2xl font-bold shadow-md group-hover:scale-110 transition-transform duration-300">
                                {{ getInitial(t.parent_name) }}
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-amber-400 rounded-full flex items-center justify-center text-white text-xs shadow-md">
                                💬
                            </div>
                        </div>
                        
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 text-lg">{{ t.parent_name }}</h4>
                            <p class="text-emerald-600 text-sm font-medium">
                                <span class="inline-block mr-1">👧</span> 
                                Orang tua dari: <span class="font-semibold">{{ t.child_name }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="relative mt-4">
                        <svg class="absolute -top-2 -left-2 w-8 h-8 text-emerald-300 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                        </svg>
                        <p class="text-gray-600 italic pl-6 leading-relaxed min-h-[80px]">
                            "{{ t.content }}"
                        </p>
                    </div>
                    
                    <div class="mt-4 pt-3 border-t border-emerald-200 flex justify-between items-center text-xs text-emerald-500">
                        <span class="flex items-center gap-1">
                            <span>📅</span> {{ formatDate(t.created_at) }}
                        </span>
                        <span class="flex gap-2">
                            <span class="cursor-pointer hover:text-red-500 transition-colors">🤲 Doakan</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}
</style>