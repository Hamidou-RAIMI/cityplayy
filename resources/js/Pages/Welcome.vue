<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Globe, MapPin, Puzzle, Users, Rocket, ChevronDown } from 'lucide-vue-next';
import { ref, computed, onMounted, onUnmounted } from 'vue';

// ── Slider state ──
const current = ref(0);
const total = 3;
const isAnimating = ref(false);
let touchStartY = 0;

function goTo(index) {
  if (isAnimating.value || index < 0 || index >= total) return;
  isAnimating.value = true;
  current.value = index;
  setTimeout(() => (isAnimating.value = false), 750);
}

const next = () => goTo(current.value + 1);
const prev = () => goTo(current.value - 1);

// Swipe mobile
function onTouchStart(e) { touchStartY = e.touches[0].clientY; }
function onTouchEnd(e) {
  const delta = touchStartY - e.changedTouches[0].clientY;
  if (Math.abs(delta) > 60) delta > 0 ? next() : prev();
}

// Molette desktop
function onWheel(e) {
  if (Math.abs(e.deltaY) < 20) return;
  e.deltaY > 0 ? next() : prev();
}

// Clavier
function onKeyDown(e) {
  if (['ArrowDown', ' '].includes(e.key)) { e.preventDefault(); next(); }
  if (e.key === 'ArrowUp') { e.preventDefault(); prev(); }
}

onMounted(() => window.addEventListener('keydown', onKeyDown));
onUnmounted(() => window.removeEventListener('keydown', onKeyDown));

const trackTransform = computed(() => `translateY(-${current.value * 100}%)`);
</script>

<template>
  <Head>
    <title>CityPlay — Découvrez le Bénin en jouant</title>
    <meta name="description" content="Explorez les trésors culturels du Bénin à travers un jeu d'énigmes géolocalisé. Parcourez les monuments, résolvez des mystères et vivez l'histoire." />
    <meta property="og:title" content="CityPlay — Découvrez le Bénin en jouant" />
    <meta property="og:description" content="Le jeu d'exploration culturelle du Bénin. Parcourez les villes, résolvez des énigmes historiques et découvrez le patrimoine béninois." />
    <meta property="og:image" content="/images/logo.png" />
    <meta property="og:type" content="website" />
  </Head>

  <div
    class="h-screen-safe overflow-hidden relative bg-gradient-to-b from-blue-200 via-white to-blue-200 font-sans"
    @wheel.prevent="onWheel"
    @touchstart.passive="onTouchStart"
    @touchend.passive="onTouchEnd"
  >
    <!-- ═══════════════════════════════════════════ -->
    <!--           ARRIÈRE-PLAN PARTAGÉ              -->
    <!-- ═══════════════════════════════════════════ -->
    <div class="absolute inset-0 pointer-events-none z-0">
      <div class="absolute -top-40 -left-40 w-[28rem] h-[28rem] bg-cyan-300/20 rounded-full blur-3xl sm:blur-[120px] animate-[pulse_8s_infinite_alternate]"></div>
      <div class="absolute top-1/2 left-1/3 w-[22rem] h-[22rem] bg-blue-300/10 rounded-full blur-3xl sm:blur-[140px]"></div>
      <div class="absolute -bottom-40 -right-40 w-[28rem] h-[28rem] bg-amber-300/15 rounded-full blur-3xl sm:blur-[120px] animate-[pulse_10s_infinite_alternate_2s]"></div>
      <!-- Filigrane logo (desktop uniquement) -->
      <div class="hidden sm:flex absolute inset-0 items-center justify-center overflow-hidden select-none">
        <img src="/images/logo.png" alt="" class="w-[50vw] max-w-none h-auto object-contain opacity-[0.06] filter grayscale" />
      </div>
    </div>

    <!-- ═══════════════════════════════════════════ -->
    <!--     IMAGES DÉCORATIVES DESKTOP (fixes)      -->
    <!-- ═══════════════════════════════════════════ -->
    <div
      class="hidden lg:block fixed left-[6vw] top-[22%] w-[16vw] max-w-[220px] pointer-events-none z-[1] animate-float-left transition-opacity duration-500"
      :class="current === 0 ? 'opacity-100' : 'opacity-0'"
    >
      <div class="relative w-full aspect-[3/4] rounded-[2.5rem] overflow-hidden border border-white/60 bg-white/30 p-2 shadow-[12px_12px_24px_rgba(163,177,198,0.15),-12px_-12px_24px_#ffffff] backdrop-blur-md">
        <img src="/images/welcome_left.jpg" alt="" class="w-full h-full object-cover rounded-[2rem] opacity-80 filter grayscale brightness-95" />
        <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
      </div>
    </div>
    <div
      class="hidden lg:block fixed right-[6vw] top-[22%] w-[16vw] max-w-[220px] pointer-events-none z-[1] animate-float-right transition-opacity duration-500"
      :class="current === 0 ? 'opacity-100' : 'opacity-0'"
    >
      <div class="relative w-full aspect-[3/4] rounded-[2.5rem] overflow-hidden border border-white/60 bg-white/30 p-2 shadow-[12px_12px_24px_rgba(163,177,198,0.15),-12px_-12px_24px_#ffffff] backdrop-blur-md">
        <img src="/images/welcome_right.jpg" alt="" class="w-full h-full object-cover rounded-[2rem] opacity-80 filter grayscale brightness-95" />
        <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════ -->
    <!--              HEADER FLOTTANT                -->
    <!-- ═══════════════════════════════════════════ -->
    <header class="fixed top-0 left-0 right-0 z-50 px-4 sm:px-6 md:px-12 py-2.5 sm:py-3 bg-white/30 backdrop-blur-xl border-b border-white/40 shadow-sm">
      <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-2">
          <img src="/images/logo.png" alt="CityPlay" class="h-7 sm:h-9 w-auto rounded-xl shadow-sm border border-white/50" />
          <span class="text-lg sm:text-xl font-black tracking-[0.1em] bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent select-none">
            CITYPLAY
          </span>
        </div>
        <div class="flex items-center gap-3 sm:gap-5">
          <Link href="/login" class="text-[11px] sm:text-xs font-black uppercase tracking-wider text-slate-500 hover:text-slate-800 transition-colors">
            Connexion
          </Link>
          <Link
            href="/register"
            class="text-[11px] sm:text-xs font-black uppercase tracking-wider bg-gradient-to-br from-cyan-400 to-blue-500 px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-white shadow-sm border border-white/30 active:scale-95 transition-all"
          >
            S'inscrire
          </Link>
        </div>
      </div>
    </header>

    <!-- ═══════════════════════════════════════════ -->
    <!--              PISTE DES SLIDES               -->
    <!-- ═══════════════════════════════════════════ -->
    <div
      class="transition-transform duration-700 ease-[cubic-bezier(0.65,0,0.35,1)] will-change-transform"
      :style="{ transform: trackTransform }"
    >

      <!-- ───────── SLIDE 1 : Découverte ───────── -->
      <section class="h-screen-safe relative flex items-center justify-center px-6 pt-14">
        <!-- Images décoratives mobile -->
        <div class="absolute left-[-0.5rem] top-[15%] w-[32%] max-w-[140px] lg:hidden pointer-events-none z-0 opacity-[0.14] animate-float-left">
          <img src="/images/welcome_left.jpg" alt="" class="w-full h-auto object-cover rounded-r-[2rem] filter grayscale brightness-90 shadow-md" />
        </div>
        <div class="absolute right-[-0.5rem] top-[55%] w-[32%] max-w-[140px] lg:hidden pointer-events-none z-0 opacity-[0.14] animate-float-right">
          <img src="/images/welcome_right.jpg" alt="" class="w-full h-auto object-cover rounded-l-[2rem] filter grayscale brightness-90 shadow-md" />
        </div>

        <!-- Contenu slide 1 -->
        <div
          class="relative z-10 text-center max-w-3xl mx-auto transition-all"
          :class="current === 0 ? 'opacity-100 translate-y-0 duration-500 delay-200' : 'opacity-0 translate-y-6 duration-300'"
        >
          <div class="space-y-4 sm:space-y-6">
            <div class="inline-flex items-center gap-2 bg-cyan-500/10 border border-cyan-200/30 px-4 py-1.5 rounded-full shadow-sm">
              <Globe class="w-4 h-4 text-cyan-600 animate-spin-slow" />
              <span class="text-xs font-black uppercase tracking-[0.2em] text-cyan-600">Bienvenue au Bénin</span>
            </div>

            <h1 class="text-3xl sm:text-4xl md:text-6xl font-black tracking-tight leading-[1.1] text-slate-800">
              Découvrez le Bénin<br class="sm:hidden" /> en jouant
            </h1>

            <p class="text-sm sm:text-base md:text-lg text-slate-500 leading-relaxed max-w-2xl mx-auto font-medium px-2">
              Des palais royaux d'Abomey aux marchés de Cotonou, explorez les trésors culturels du Bénin
              à travers un jeu d'énigmes géolocalisé.
            </p>
          </div>
        </div>
      </section>

      <!-- ───────── SLIDE 2 : Le Concept ───────── -->
      <section class="h-screen-safe relative flex items-center justify-center px-4 sm:px-6 pt-14">
        <div
          class="relative z-10 w-full max-w-4xl mx-auto transition-all"
          :class="current === 1 ? 'opacity-100 translate-y-0 duration-500 delay-200' : 'opacity-0 translate-y-6 duration-300'"
        >
          <div class="text-center mb-5 sm:mb-8 space-y-1.5">
            <p class="text-xs uppercase tracking-[0.3em] font-black text-cyan-600">Le Concept</p>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-800">Comment ça marche ?</h2>
          </div>

          <div class="grid gap-3 sm:gap-5 md:grid-cols-3">
            <!-- Card 1 : Géolocalisation -->
            <div class="bg-white/30 border border-white/50 rounded-2xl p-4 sm:p-5 text-center backdrop-blur-sm shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff]">
              <div class="w-11 h-11 sm:w-14 sm:h-14 bg-cyan-500/10 border border-cyan-200/20 rounded-2xl flex items-center justify-center mx-auto mb-2.5 sm:mb-4 text-cyan-600">
                <MapPin class="w-5 h-5 sm:w-6 sm:h-6" />
              </div>
              <h3 class="font-black text-slate-800 mb-1 uppercase text-xs sm:text-sm tracking-wider">Découverte physique</h3>
              <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed">
                La géolocalisation valide votre présence au pied du monument.
              </p>
            </div>

            <!-- Card 2 : Énigmes -->
            <div class="bg-white/30 border border-white/50 rounded-2xl p-4 sm:p-5 text-center backdrop-blur-sm shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff]">
              <div class="w-11 h-11 sm:w-14 sm:h-14 bg-amber-500/10 border border-amber-200/20 rounded-2xl flex items-center justify-center mx-auto mb-2.5 sm:mb-4 text-amber-600">
                <Puzzle class="w-5 h-5 sm:w-6 sm:h-6" />
              </div>
              <h3 class="font-black text-slate-800 mb-1 uppercase text-xs sm:text-sm tracking-wider">Énigmes d'histoire</h3>
              <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed">
                Résolvez l'énigme historique pour débloquer l'histoire du lieu.
              </p>
            </div>

            <!-- Card 3 : Modes de jeu -->
            <div class="bg-white/30 border border-white/50 rounded-2xl p-4 sm:p-5 text-center backdrop-blur-sm shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff]">
              <div class="w-11 h-11 sm:w-14 sm:h-14 bg-emerald-500/10 border border-emerald-200/20 rounded-2xl flex items-center justify-center mx-auto mb-2.5 sm:mb-4 text-emerald-600">
                <Users class="w-5 h-5 sm:w-6 sm:h-6" />
              </div>
              <h3 class="font-black text-slate-800 mb-1 uppercase text-xs sm:text-sm tracking-wider">Solo ou Équipe</h3>
              <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed">
                Jouez seul, en coopération avec vos amis ou en duel compétitif.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- ───────── SLIDE 3 : L'Appel (CTA) ───────── -->
      <section class="h-screen-safe relative flex items-center justify-center px-6 pt-14">
        <div
          class="relative z-10 text-center max-w-2xl mx-auto transition-all"
          :class="current === 2 ? 'opacity-100 translate-y-0 duration-500 delay-200' : 'opacity-0 translate-y-6 duration-300'"
        >
          <div class="space-y-5 sm:space-y-7">
            <h2 class="text-2xl sm:text-3xl md:text-5xl font-black tracking-tight leading-[1.1] text-slate-800">
              Prêt pour l'aventure ?
            </h2>

            <p class="text-sm sm:text-base text-slate-500 font-medium leading-relaxed max-w-lg mx-auto px-2">
              Marchez sur les traces des guerrières Amazones, percez les mystères du Vodoun
              et résolvez des énigmes palpitantes au cœur des villes du Bénin.
            </p>

            <div>
              <Link
                href="/register"
                class="inline-flex items-center gap-3 bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-600 px-8 py-4 sm:px-10 sm:py-5 text-sm font-black uppercase tracking-widest rounded-2xl active:scale-95 transition-all duration-300 shadow-lg border border-white/30 text-white"
              >
                <span>Commencer l'aventure</span>
                <Rocket class="w-5 h-5" />
              </Link>
            </div>

            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">
              Gratuit · Créez votre compte en 30 secondes
            </p>

            <!-- Mini footer -->
            <p class="text-[11px] text-slate-300 font-bold tracking-widest uppercase font-mono pt-2 sm:pt-6">
              © 2026 CITYPLAY. Tous droits réservés.
            </p>
          </div>
        </div>
      </section>
    </div>

    <!-- ═══════════════════════════════════════════ -->
    <!--           NAVIGATION OVERLAY                -->
    <!-- ═══════════════════════════════════════════ -->

    <!-- Indicateurs de progression (droite) -->
    <div class="fixed right-3 sm:right-5 top-1/2 -translate-y-1/2 z-50 flex flex-col gap-2.5">
      <button
        v-for="i in total"
        :key="i"
        @click="goTo(i - 1)"
        class="w-2.5 h-2.5 rounded-full transition-all duration-300 border"
        :class="current === i - 1
          ? 'bg-cyan-500 border-cyan-400 scale-125 shadow-[0_0_8px_rgba(6,182,212,0.4)]'
          : 'bg-white/50 border-slate-300/50 hover:bg-white/80'"
        :aria-label="'Section ' + i"
      />
    </div>

    <!-- Bouton Suivant (slides 1 & 2) -->
    <Transition name="fade">
      <button
        v-if="current < total - 1"
        @click="next"
        class="fixed bottom-6 sm:bottom-10 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center gap-1 px-6 py-2 rounded-full bg-white/30 border border-white/50 backdrop-blur-md shadow-sm text-slate-600 hover:text-slate-800 hover:bg-white/50 active:scale-95 transition-all"
      >
        <span class="text-xs font-black uppercase tracking-[0.2em]">Suivant</span>
        <ChevronDown class="w-4 h-4 animate-bounce-slow" />
      </button>
    </Transition>

    <!-- Compteur de slide -->
    <div class="fixed bottom-3 sm:bottom-4 right-3 sm:right-5 z-50 text-[10px] font-mono font-bold text-slate-400/60 tracking-wider select-none">
      {{ current + 1 }}/{{ total }}
    </div>
  </div>
</template>

<style>
/* Hauteur sécurisée mobile (barre d'adresse) */
.h-screen-safe {
  height: 100vh;
  height: 100dvh;
}

/* Animations */
.animate-spin-slow {
  animation: spin 20s linear infinite;
}
.animate-bounce-slow {
  animation: bounceSmall 2s infinite;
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
@keyframes bounceSmall {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-4px); }
}
@keyframes floatLeft {
  0%, 100% { transform: translateY(0) rotate(-1deg); }
  50% { transform: translateY(-12px) rotate(1deg); }
}
@keyframes floatRight {
  0%, 100% { transform: translateY(0) rotate(1deg); }
  50% { transform: translateY(-12px) rotate(-1deg); }
}

/* Transition fade pour le bouton Suivant */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
