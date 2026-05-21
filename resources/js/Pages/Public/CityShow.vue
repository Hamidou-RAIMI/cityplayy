<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environment']);
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-900 font-sans relative overflow-hidden">
    <!-- Arrière-plan stylisé pour la profondeur de champ -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/20 rounded-full blur-[120px] pointer-events-none"></div>
    
    <!-- Filigrane logo en arrière-plan -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
      <img src="/images/logo.png" alt="" class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-20 filter grayscale" />
    </div>

    <div class="relative z-10">
      <header class="border-b border-white/40 bg-white/20 backdrop-blur-md shadow-[0_4px_20px_rgba(163,177,198,0.08)]">
        <div class="max-w-6xl mx-auto flex h-16 items-center justify-between px-4">
          <Link :href="route('public.index')" class="flex items-center gap-2 text-slate-600 font-bold hover:text-cyan-600 transition">
            ← Retour aux villes
          </Link>
          <div class="flex items-center gap-3">
            <Link :href="route('login')" class="text-slate-600 font-bold hover:text-cyan-600 transition">
              Se connecter
            </Link>
            <Link :href="route('register')" class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-2.5 text-sm font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all">
              S'inscrire
            </Link>
          </div>
        </div>
      </header>

      <main class="max-w-6xl mx-auto px-4 py-12">
        <section class="mb-12">
          <div v-if="environment.image_path" class="mb-6">
            <img
              :src="environment.image_path.startsWith('http') || environment.image_path.startsWith('/storage/') ? environment.image_path : '/storage/' + environment.image_path"
              :alt="environment.name"
              class="w-full h-64 object-cover rounded-[2.5rem] border border-white/50 shadow-xl"
            />
          </div>
          <h1 class="text-4xl font-black mb-4 text-slate-800">{{ environment.name }}</h1>
          <p class="text-xl text-slate-600 font-bold">
            Mairie : {{ environment.mairie?.name || 'Non renseigné' }}
          </p>
        </section>

        <section class="rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8 mb-8">
          <h2 class="text-2xl font-black text-cyan-600 mb-4">À propos de cette ville</h2>
          <p class="text-slate-600 font-medium leading-relaxed">{{ environment.conclusion_message }}</p>
        </section>

        <section class="mb-8">
          <h2 class="text-2xl font-black text-slate-800 mb-6">Lieux et énigmes ({{ environment.locations?.length || 0 }})</h2>
          
          <div v-if="environment.locations && environment.locations.length > 0" class="space-y-4">
            <div v-for="loc in environment.locations" :key="loc.id" class="rounded-2xl border border-white/50 bg-white/50 shadow-sm p-6 hover:shadow-inner transition-all">
              <div class="flex items-start gap-4">
                <div v-if="loc.image_path" class="flex-shrink-0">
                  <img
                    :src="loc.image_path.startsWith('http') || loc.image_path.startsWith('/storage/') ? loc.image_path : '/storage/' + loc.image_path"
                    :alt="loc.name"
                    class="w-24 h-24 object-cover rounded-xl border border-white/50 shadow-sm"
                  />
                </div>
                <div class="flex-1 min-w-0">
                  <h3 class="text-xl font-bold text-slate-800 mb-2">{{ loc.name }}</h3>
                  <p v-if="loc.description" class="text-slate-500 text-sm mb-4 font-medium">
                    {{ loc.description }}
                  </p>
                  
                  <!-- Énigmes du lieu - uniquement les titres -->
                  <div v-if="loc.enigmas && loc.enigmas.length > 0" class="mt-4 pt-4 border-t border-white/30">
                    <h4 class="text-sm font-black text-slate-700 mb-3 uppercase tracking-wider">
                      Énigmes disponibles ({{ loc.enigmas.length }})
                    </h4>
                    <div class="space-y-2">
                      <div
                        v-for="enigma in loc.enigmas"
                        :key="enigma.id"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg bg-white/30 border border-white/20"
                      >
                        <span class="text-lg">🧩</span>
                        <span class="text-sm font-bold text-slate-700">{{ enigma.question_text }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="text-center mt-12">
          <Link
            :href="route('register')"
            class="inline-flex rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-8 py-4 text-lg font-extrabold uppercase tracking-widest text-white shadow-[2px_2px_12px_rgba(163,177,198,0.4)] hover:from-cyan-300 hover:to-blue-400 hover:-translate-y-1 active:scale-95 transition-all"
          >
            Démarrer l'aventure
          </Link>
        </section>
      </main>
    </div>
  </div>
</template>
