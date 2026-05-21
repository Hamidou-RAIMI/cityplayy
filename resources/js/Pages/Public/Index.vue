<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environments']);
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
          <Link :href="route('public.index')" class="flex items-center gap-2 hover:scale-105 transition-transform duration-300">
            <img src="/images/logo.png" alt="CityPlay Logo" class="h-10 w-auto rounded-xl shadow-[2px_2px_5px_rgba(163,177,198,0.25),-2px_-2px_5px_#ffffff] border border-white/50" />
            <span class="text-xl font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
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
        <section class="text-center mb-12">
          <h1 class="text-4xl md:text-5xl font-black mb-4 text-slate-800">
            Découvrez les villes en jouant !
          </h1>
          <p class="text-xl text-slate-600 max-w-2xl mx-auto font-medium">
            Explorez les villes, résolvez des énigmes et participez à des jeux de piste urbains passionnants.
          </p>
        </section>

        <section>
          <h2 class="text-2xl font-black mb-6 text-slate-800">Villes disponibles ({{ environments.length }})</h2>
          
          <div v-if="environments.length > 0" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="env in environments" :key="env.id" class="rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] overflow-hidden hover:shadow-inner transition-all duration-300 flex flex-col">
              <div v-if="env.image_path">
                <img
                  :src="env.image_path.startsWith('http') || env.image_path.startsWith('/storage/') ? env.image_path : '/storage/' + env.image_path"
                  :alt="env.name"
                  class="w-full h-48 object-cover"
                />
              </div>
              <div class="p-6 flex-1 flex flex-col">
                <h3 class="text-xl font-black mb-2 text-cyan-600">{{ env.name }}</h3>
                <p class="text-slate-600 font-bold text-sm mb-4">
                  Mairie : {{ env.mairie?.name || 'Non renseigné' }}
                </p>
                <p class="text-slate-500 text-xs mb-6 font-medium flex-1">
                  {{ env.conclusion_message?.substring(0, 100) }}{{ env.conclusion_message?.length > 100 ? '...' : '' }}
                </p>
                <Link
                  :href="route('public.city.show', env.id)"
                  class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-2.5 text-sm font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all mt-auto"
                >
                  Découvrir la ville
                </Link>
              </div>
            </div>
          </div>
          
          <p v-else class="text-center text-slate-500 font-bold py-12">
            Aucune ville disponible pour le moment.
          </p>
        </section>
      </main>
    </div>
  </div>
</template>
