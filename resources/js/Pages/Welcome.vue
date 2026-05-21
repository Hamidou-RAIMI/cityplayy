<script setup>
import { Link } from '@inertiajs/vue3';
import { Globe, MapPin, Puzzle, Users, Rocket } from 'lucide-vue-next';
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 font-sans relative overflow-hidden flex flex-col justify-between selection:bg-cyan-500/20 selection:text-cyan-800">
    <!-- Sphères lumineuses d'arrière-plan pour la profondeur de champ (Blobs soft) -->
    <div class="absolute -top-40 -left-40 w-[35rem] h-[35rem] bg-cyan-300/20 rounded-full blur-[120px] pointer-events-none animate-[pulse_8s_infinite_alternate]"></div>
    <div class="absolute top-1/2 left-1/3 w-[30rem] h-[30rem] bg-blue-300/10 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-[35rem] h-[35rem] bg-amber-300/15 rounded-full blur-[120px] pointer-events-none animate-[pulse_10s_infinite_alternate_2s]"></div>
    
    <!-- Filigrane logo en arrière-plan (Plus visible) -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
      <img src="/images/logo.png" alt="" class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-[0.09] filter grayscale" />
    </div>

    <!-- Version Mobile/Tablette (Images plus prononcées et légèrement décalées vers le centre) -->
    <div class="absolute left-[-0.5rem] top-[22%] w-[40%] max-w-[170px] lg:hidden pointer-events-none z-0 opacity-[0.18] animate-float-left">
      <img src="/images/welcome_left.jpg" alt="" class="w-full h-auto object-cover rounded-r-[2.5rem] filter grayscale brightness-90 shadow-md border-y border-r border-white/40" />
    </div>
    <div class="absolute right-[-0.5rem] top-[42%] w-[40%] max-w-[170px] lg:hidden pointer-events-none z-0 opacity-[0.18] animate-float-right">
      <img src="/images/welcome_right.jpg" alt="" class="w-full h-auto object-cover rounded-l-[2.5rem] filter grayscale brightness-90 shadow-md border-y border-l border-white/40" />
    </div>


    <!-- Version Ordinateur (Cartes flottantes neumorphiques et animées) -->
    <div class="fixed left-[7vw] top-[28%] w-[18vw] max-w-[240px] hidden lg:block pointer-events-none z-0 animate-fade-in animate-float-left">
      <div class="relative w-full aspect-[3/4] rounded-[2.5rem] overflow-hidden border border-white/60 bg-white/30 p-2.5 shadow-[12px_12px_24px_rgba(163,177,198,0.15),-12px_-12px_24px_#ffffff] backdrop-blur-md">
        <img src="/images/welcome_left.jpg" alt="Dessin historique" class="w-full h-full object-cover rounded-[2rem] opacity-80 filter grayscale brightness-95 hover:scale-105 transition-transform duration-500" />
        <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
      </div>
    </div>
    
    <div class="fixed right-[7vw] top-[28%] w-[18vw] max-w-[240px] hidden lg:block pointer-events-none z-0 animate-fade-in animate-float-right">
      <div class="relative w-full aspect-[3/4] rounded-[2.5rem] overflow-hidden border border-white/60 bg-white/30 p-2.5 shadow-[12px_12px_24px_rgba(163,177,198,0.15),-12px_-12px_24px_#ffffff] backdrop-blur-md">
        <img src="/images/welcome_right.jpg" alt="Masque traditionnel" class="w-full h-full object-cover rounded-[2rem] opacity-80 filter grayscale brightness-95 hover:scale-105 transition-transform duration-500" />
        <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
      </div>
    </div>



    <!-- Header Glassmorphic & Neumorphic -->
    <header class="sticky top-0 z-50 px-6 md:px-12 py-4 bg-white/40 backdrop-blur-xl border-b border-white/50 relative shadow-sm">
      <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-2.5">
          <img src="/images/logo.png" alt="CityPlay Logo" class="h-9 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.2),-4px_-4px_10px_#ffffff] border border-white/50" />
          <span class="text-xl font-black tracking-[0.1em] bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent select-none">
            CITYPLAY
          </span>
        </div>
        <div class="flex items-center gap-6">
          <Link href="/login" class="text-xs font-black uppercase tracking-wider text-slate-500 hover:text-slate-800 transition-colors duration-300">
            Connexion
          </Link>
          <Link 
            href="/register" 
            class="text-xs font-black uppercase tracking-wider bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 rounded-xl text-white shadow-[2px_2px_8px_rgba(163,177,198,0.3)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all duration-300 border border-white/30"
          >
            S'inscrire
          </Link>
        </div>
      </div>
    </header>

    <main class="relative z-10 px-6 py-12 md:py-20 flex-grow">
      <div class="max-w-5xl mx-auto space-y-24">
        
        <!-- Section Hero : Histoire immersive du Bénin -->
        <section class="text-center space-y-8 max-w-4xl mx-auto">
          <div class="inline-flex items-center gap-2 bg-cyan-500/10 border border-cyan-200/30 px-5 py-2 rounded-full shadow-sm animate-bounce-slow">
            <Globe class="w-4 h-4 text-cyan-600 animate-spin-slow" />
            <span class="text-[10px] font-black uppercase tracking-[0.25em] text-cyan-600">
              Bienvenue au Bénin
            </span>
          </div>
          
          <h2 class="text-4xl md:text-6xl font-black tracking-tight leading-[1.1] text-slate-800">
            Découvrez le Bénin en jouant
          </h2>
          
          <div class="text-base md:text-lg text-slate-500 leading-relaxed max-w-3xl mx-auto space-y-6 font-medium">
            <p>
              Au cœur de l'Afrique de l'Ouest, le Bénin, ancienne terre du prestigieux royaume de Dahomey, 
              vous ouvre ses portes. Des palais royaux légendaires d'Abomey aux marchés dynamiques de Cotonou, 
              chaque ruelle et chaque place recèle des trésors historiques et culturels qui n'attendent que votre passage.
            </p>
            <p>
              Préparez-vous à marcher sur les traces des légendaires guerrières Amazones, à percer les mystères 
              traditionnels du Vodoun, et à résoudre des énigmes palpitantes au gré de votre aventure.
            </p>
          </div>
        </section>

        <!-- Section Concept : Qu'est-ce que CityPlay ? (Cards premium light glassmorphic) -->
        <section class="bg-white/45 border border-white/50 rounded-[3rem] p-8 md:p-12 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.2),-12px_-12px_24px_#ffffff] relative overflow-hidden group">
          <div class="absolute -top-24 -right-24 w-48 h-48 bg-cyan-300/10 rounded-full blur-3xl group-hover:bg-cyan-300/15 transition-colors duration-700"></div>
          
          <div class="text-center mb-12 space-y-2">
            <p class="text-xs uppercase tracking-[0.3em] font-black text-cyan-600">Le Concept</p>
            <h3 class="text-3xl md:text-4xl font-black text-slate-800">Qu'est-ce que CityPlay ?</h3>
            <p class="text-slate-400 text-xs font-bold max-w-lg mx-auto">
              CityPlay transforme la découverte culturelle d'une ville en une aventure immersive interactive.
            </p>
          </div>
          
          <div class="grid gap-6 md:grid-cols-3">
            <!-- Card 1 -->
            <div class="bg-white/20 border border-white/40 rounded-2xl p-6 text-center hover:bg-white/50 hover:border-cyan-500/20 active:scale-[0.98] transition-all duration-300 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] flex flex-col justify-between">
              <div>
                <div class="w-14 h-14 bg-cyan-500/10 border border-cyan-200/20 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-sm text-cyan-600">
                  <MapPin class="w-6 h-6" />
                </div>
                <h4 class="font-black text-slate-800 mb-2 uppercase text-sm tracking-wider">Découverte physique</h4>
                <p class="text-xs text-slate-500 font-bold leading-relaxed">
                  Allez sur le terrain. Le système de géolocalisation valide votre présence uniquement lorsque vous êtes au pied du monument.
                </p>
              </div>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-white/20 border border-white/40 rounded-2xl p-6 text-center hover:bg-white/50 hover:border-amber-500/20 active:scale-[0.98] transition-all duration-300 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] flex flex-col justify-between">
              <div>
                <div class="w-14 h-14 bg-amber-500/10 border border-amber-200/20 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-sm text-amber-600">
                  <Puzzle class="w-6 h-6" />
                </div>
                <h4 class="font-black text-slate-800 mb-2 uppercase text-sm tracking-wider">Énigmes d'histoire</h4>
                <p class="text-xs text-slate-500 font-bold leading-relaxed">
                  Chaque lieu abrite un secret. Résolvez l'énigme historique posée par la mairie pour débloquer l'histoire et les photos de l'étape.
                </p>
              </div>
            </div>
            
            <!-- Card 3 -->
            <div class="bg-white/20 border border-white/40 rounded-2xl p-6 text-center hover:bg-white/50 hover:border-emerald-500/20 active:scale-[0.98] transition-all duration-300 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] flex flex-col justify-between">
              <div>
                <div class="w-14 h-14 bg-emerald-500/10 border border-emerald-200/20 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-sm text-emerald-600">
                  <Users class="w-6 h-6" />
                </div>
                <h4 class="font-black text-slate-800 mb-2 uppercase text-sm tracking-wider">Coopération & Duel</h4>
                <p class="text-xs text-slate-500 font-bold leading-relaxed">
                  Jouez en Solo pour votre culture, rejoignez vos amis en mode Équipe coopératif ou défiez-les en duel Challenge compétitif.
                </p>
              </div>
            </div>
          </div>
        </section>

        <!-- Section CTA (Call To Action) -->
        <section class="text-center space-y-6">
          <Link 
            href="/login" 
            class="inline-flex items-center gap-3 bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-600 px-10 py-5 text-sm font-black uppercase tracking-widest rounded-2xl hover:from-cyan-300 hover:to-indigo-500 active:scale-95 transition-all duration-300 shadow-[4px_4px_15px_rgba(163,177,198,0.3)] border border-white/30 text-white"
          >
            <span>Commencer l'aventure</span>
            <Rocket class="w-5 h-5 animate-pulse" />
          </Link>
          
          <p class="text-xs text-slate-400 font-extrabold max-w-sm mx-auto leading-relaxed uppercase tracking-wider">
            Rejoignez-nous maintenant pour explorer les secrets du Bénin !
          </p>
        </section>
      </div>
    </main>

    <!-- Footer Glassmorphic -->
    <footer class="text-center py-8 border-t border-slate-200 bg-white/10 relative z-10">
      <p class="text-[10px] text-slate-400 font-bold tracking-widest uppercase font-mono">
        © 2026 CITYPLAY. Tous droits réservés.
      </p>
    </footer>
  </div>
</template>

<style>
.animate-spin-slow {
  animation: spin 20s linear infinite;
}
.animate-bounce-slow {
  animation: bounce 3s infinite;
}
.animate-float-left {
  animation: floatLeft 6s ease-in-out infinite;
}
.animate-float-right {
  animation: floatRight 7s ease-in-out infinite;
}
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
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
