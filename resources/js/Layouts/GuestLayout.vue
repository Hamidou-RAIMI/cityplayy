<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center pt-6 sm:justify-center sm:pt-0 bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 relative overflow-hidden font-sans">
        <!-- Arrière-plan stylisé pour la profondeur de champ -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/10 rounded-full blur-[120px] pointer-events-none"></div>
        
        <!-- Filigrane logo en arrière-plan -->
        <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
          <img src="/images/logo.png" alt="" class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-20 filter grayscale" />
        </div>

        <div class="relative z-10 mb-6">
            <Link href="/" class="flex flex-col items-center gap-2 hover:scale-105 transition-transform duration-300">
                <img src="/images/logo.png" alt="CityPlay Logo" class="h-20 w-auto rounded-2xl shadow-[4px_4px_10px_rgba(163,177,198,0.25),-4px_-4px_10px_#ffffff] border border-white/50" />
                <span class="text-2xl font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
            </Link>
        </div>

        <div
            class="mt-2 w-full overflow-hidden px-8 py-8 sm:max-w-md bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] relative z-10"
        >
            <slot />
        </div>
        <ToastContainer />
    </div>
</template>
