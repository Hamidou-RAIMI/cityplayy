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

        <!-- Version Mobile/Tablette (Images d'arrière-plan artistiques en gros plan) -->
        <div class="absolute left-[-2rem] top-[18%] w-[45%] max-w-[200px] lg:hidden pointer-events-none z-0 opacity-[0.20] animate-float-left">
          <img src="/images/login_left.jpg" alt="" class="w-full h-auto object-cover rounded-r-[3rem] filter grayscale brightness-90 shadow-md border-y border-r border-white/40" />
        </div>
        <div class="absolute right-[-2rem] top-[48%] w-[45%] max-w-[200px] lg:hidden pointer-events-none z-0 opacity-[0.20] animate-float-right">
          <img src="/images/login_right.jpg" alt="" class="w-full h-auto object-cover rounded-l-[3rem] filter grayscale brightness-90 shadow-md border-y border-l border-white/40" />
        </div>

        <!-- Version Ordinateur (Cartes flottantes en gros plan, neumorphiques et animées) -->
        <div class="fixed left-[5vw] top-[22%] w-[20vw] max-w-[280px] hidden lg:block pointer-events-none z-0 animate-fade-in animate-float-left">
          <div class="relative w-full aspect-[3/4] rounded-[2.5rem] overflow-hidden border border-white/60 bg-white/30 p-2.5 shadow-[12px_12px_24px_rgba(163,177,198,0.15),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <img src="/images/login_left.jpg" alt="Relief historique" class="w-full h-full object-cover rounded-[2rem] opacity-90 filter grayscale brightness-95 hover:scale-105 transition-transform duration-500" />
            <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
          </div>
        </div>
        
        <div class="fixed right-[5vw] top-[22%] w-[20vw] max-w-[280px] hidden lg:block pointer-events-none z-0 animate-fade-in animate-float-right">
          <div class="relative w-full aspect-[3/4] rounded-[2.5rem] overflow-hidden border border-white/60 bg-white/30 p-2.5 shadow-[12px_12px_24px_rgba(163,177,198,0.15),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <img src="/images/login_right.jpg" alt="Sculpture traditionnelle" class="w-full h-full object-cover rounded-[2rem] opacity-90 filter grayscale brightness-95 hover:scale-105 transition-transform duration-500" />
            <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
          </div>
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

<style>
.animate-float-left {
  animation: floatLeft 6s ease-in-out infinite;
}
.animate-float-right {
  animation: floatRight 7s ease-in-out infinite;
}
@keyframes floatLeft {
  0%, 100% { transform: translateY(0) rotate(-1deg); }
  50% { transform: translateY(-12px) rotate(1deg); }
}
@keyframes floatRight {
  0%, 100% { transform: translateY(0) rotate(1deg); }
  50% { transform: translateY(-12px) rotate(-1deg); }
}
</style>
