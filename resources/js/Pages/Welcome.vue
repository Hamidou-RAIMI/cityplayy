<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white font-sans relative overflow-hidden">
    <!-- Arrière-plan décoratif -->
    <div class="absolute -top-40 -left-40 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl"></div>
    
    <!-- Header -->
    <header class="flex justify-between items-center px-6 py-4 relative z-10 border-b border-white/10">
      <h1 class="text-2xl font-black tracking-tight bg-gradient-to-r from-cyan-400 to-amber-400 bg-clip-text text-transparent">CITYPLAY</h1>
      <div class="flex gap-3">
        <Link href="/login" class="text-sm font-bold text-white/80 hover:text-white transition">
          Connexion
        </Link>
        <Link href="/register" class="text-sm font-bold bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-2.5 rounded-xl hover:from-cyan-400 hover:to-blue-500 transition shadow-lg">
          S'inscrire
        </Link>
      </div>
    </header>

    <main class="relative z-10 px-6 py-12">
      <div class="max-w-4xl mx-auto space-y-16">
        
        <!-- Section 1: Histoire immersive du Bénin -->
        <section class="text-center space-y-6">
          <span class="inline-block text-[11px] font-black uppercase tracking-widest text-cyan-400 bg-cyan-500/10 border border-cyan-500/20 px-4 py-1.5 rounded-full">
            🌍 Bienvenue au Bénin
          </span>
          
          <h2 class="text-4xl md:text-5xl font-black leading-tight bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">
            Découvrez la perle de l'Afrique de l'Ouest
          </h2>
          
          <div class="max-w-3xl mx-auto text-lg text-slate-300 leading-relaxed space-y-4">
            <p>
              Au cœur de l'Afrique de l'Ouest, le Bénin, ancienne terre du royaume Dahomey, 
              vous ouvre ses portes. Des palais royaux d'Abomey aux marchés colorés de Cotonou, 
              en passant par les plages de Grand-Popo, chaque coin de ce pays recèle des trésors 
              historiques et culturels qui n'attendent que vous.
            </p>
            <p>
              Imaginez marcher sur les traces des rois Amazones, résoudre des énigmes liées à 
              l'histoire du Vodoun, et découvrir les traditions qui font la richesse de ce pays 
              aux multiples visages.
            </p>
          </div>
        </section>

        <!-- Section 2: Présentation du concept CityPlay -->
        <section class="bg-white/5 border border-white/10 rounded-[2.5rem] p-8 md:p-12 backdrop-blur-sm">
          <div class="text-center mb-10">
            <h3 class="text-3xl font-black text-white mb-4">Qu'est-ce que CityPlay ?</h3>
            <p class="text-slate-400 max-w-2xl mx-auto">
              CityPlay transforme vos déplacements en une aventure interactive palpitante.
            </p>
          </div>
          
          <div class="grid gap-6 md:grid-cols-3">
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center">
              <div class="w-16 h-16 bg-cyan-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">📍</span>
              </div>
              <h4 class="font-bold text-white mb-2">Découverte physique</h4>
              <p class="text-sm text-slate-400">
                Allez physiquement sur les lieux pour résoudre les énigmes. Le GPS valide votre présence !
              </p>
            </div>
            
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center">
              <div class="w-16 h-16 bg-amber-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">🧩</span>
              </div>
              <h4 class="font-bold text-white mb-2">Énigmes géolocalisées</h4>
              <p class="text-sm text-slate-400">
                Chaque lieu cache des secrets à dévoiler. Résolvez les énigmes pour progresser !
              </p>
            </div>
            
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center">
              <div class="w-16 h-16 bg-emerald-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">👥</span>
              </div>
              <h4 class="font-bold text-white mb-2">Jouez à plusieurs</h4>
              <p class="text-sm text-slate-400">
                Mode solo, équipe ou challenge : choisissez votre façon de jouer !
              </p>
            </div>
          </div>
        </section>

        <!-- Section 3: Appel à l'action -->
        <section class="text-center">
          <Link 
            href="/index" 
            class="inline-flex items-center gap-3 bg-gradient-to-r from-cyan-500 to-blue-600 px-10 py-5 text-xl font-black rounded-[2rem] hover:from-cyan-400 hover:to-blue-500 transition-all duration-300 shadow-2xl shadow-cyan-500/20 hover:shadow-cyan-500/40 active:scale-[0.98]"
          >
            <span>🚀 Commencer l'aventure</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
            </svg>
          </Link>
          
          <p class="text-sm text-slate-500 mt-4">
            Découvrez les villes disponibles et choisissez votre première destination !
          </p>
        </section>
      </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-8 relative z-10 border-t border-white/10 mt-12">
      <p class="text-xs text-slate-500 font-mono">© 2026 CITYPLAY. Tous droits réservés.</p>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
