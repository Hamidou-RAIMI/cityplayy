<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environments']);
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-white">
    <header class="border-b border-neutral-800">
      <div class="max-w-6xl mx-auto flex h-16 items-center justify-between px-4">
        <Link :href="route('public.index')" class="flex items-center gap-2">
          <div class="h-10 w-10 rounded-full bg-cyan-600 flex items-center justify-center">
            <span class="text-lg font-bold text-white">CP</span>
          </div>
          <span class="text-xl font-semibold">CityPlayy</span>
        </Link>
        <div class="flex items-center gap-3">
          <Link :href="route('login')" class="text-neutral-400 hover:text-white transition">
            Se connecter
          </Link>
          <Link :href="route('register')" class="rounded-full bg-cyan-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-cyan-500 transition">
            S'inscrire
          </Link>
        </div>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-12">
      <section class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
          Découvrez les villes en jouant !
        </h1>
        <p class="text-xl text-neutral-400 max-w-2xl mx-auto">
          Explorez les villes, résolvez des énigmes et participez à des jeux de piste urbains passionnants.
        </p>
      </section>

      <section>
        <h2 class="text-2xl font-semibold mb-6">Villes disponibles ({{ environments.length }})</h2>
        
        <div v-if="environments.length > 0" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <div v-for="env in environments" :key="env.id" class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 overflow-hidden hover:border-cyan-600/50 transition">
            <div class="p-6">
              <h3 class="text-xl font-semibold mb-2">{{ env.name }}</h3>
              <p class="text-neutral-400 text-sm mb-4">
                Mairie : {{ env.mairie?.name || 'Non renseigné' }}
              </p>
              <p class="text-neutral-500 text-xs mb-6">
                {{ env.conclusion_message?.substring(0, 100) }}{{ env.conclusion_message?.length > 100 ? '...' : '' }}
              </p>
              <Link
                :href="route('public.city.show', env.id)"
                class="inline-flex rounded-full bg-cyan-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-cyan-500 transition"
              >
                Découvrir la ville
              </Link>
            </div>
          </div>
        </div>
        
        <p v-else class="text-center text-neutral-500 py-12">
          Aucune ville disponible pour le moment.
        </p>
      </section>
    </main>
  </div>
</template>
